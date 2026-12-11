<?
// 【說明】老師提供的資料庫工具類別：把 PDO 的連線、prepare、bindValue、execute、fetchAll 包成一個 query() 方法。
//   用法：$db = new mysql(主機, 連接埠, 帳號, 密碼, 資料庫); $rows = $db->query($sql, ['占位符名稱'=>值]);
//   呼叫順序：new mysql → __construct → connect → connectToDB → init（真正 new PDO）→ selectDB（use 資料庫）。
//   注意：這個檔案開頭用短標籤，伺服器要開 short_open_tag 才會被當成 PHP 執行（課程的 php:8-cli 映像檔預設是開的）。
# 支援php8
function xgetClass($v){ return is_object($v)?get_class($v):false; };
class mysql{
  protected static $_instance = NULL;
  protected $db_hostname = NULL;
  protected $db_port = NULL;
  protected $db_database = NULL;
  protected $db_username = NULL;
  protected $db_password = NULL;
  protected $last_connectionTime = 0;
  protected $errorMsg="";
  protected $pdo = 0;
  
  // 【說明】真正建立 PDO 連線的地方。ERRMODE_EXCEPTION 讓之後的 SQL 錯誤都丟出例外，由 _query() 的 catch 接住。
  //   連線失敗時印出主機與錯誤訊息後 exit，整支程式就停了。
  private function init(){
    $this->pdo=null;
    try {
      $this->last_connectionTime=time();
      $this->pdo=new PDO(
        "mysql:host={$this->db_hostname};port={$this->db_port};",
        $this->db_username,
        $this->db_password,
        array(
          \PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
        )
      );
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      if($this->db_database)
        $this->selectDB($this->db_database);
    }
    catch(PDOException $e){
      echo "database connect error: ({$this->db_hostname}:{$this->db_port}) \n{$e->getMessage()}\n";
      exit;
    }
  }
  // 【說明】距離上次連線超過 500 秒才重新 init()，避免長時間執行時連線逾時。第一次呼叫時 last_connectionTime 是 0，所以一定會連線。
  private function connectToDB($use=true){
    if(time()-$this->last_connectionTime>500){
      $this->init();
    }
  }
  private function prepare($sql){
    $this->connectToDB();
    try {
      return $this->pdo->prepare($sql); 
    }
    catch(PDOException $e){
      return false;
    }
  }
  // 【說明】執行已經 prepare 好的 PDOStatement：execute() 後 fetchAll(PDO::FETCH_ASSOC) 取回所有列。
  //   $limit_one 為 true 時只回傳第一列。
  //   執行失敗時印出 Database error! 與錯誤訊息，並用 print_r(debug_backtrace()) 印出呼叫過程；
  //   實測這段會把連線物件的內容（包括 db_username 與 db_password）一起印在網頁上，正式網站必須拿掉。
  private function _query($query,$limit_one=false){
    $this->connectToDB();
    if(@xgetClass($query)=='PDOStatement'){
      $this->connectToDB();
      try{
        $k=$query->execute();
        try {
          $result=$query->fetchAll(PDO::FETCH_ASSOC);
          if($limit_one){
            //if(count($result)!=1){
            //  return false;
            //}
            if(is_array($result)){
              foreach($result as $rs){
                return $rs;
              }
            }
            return false;
          }
          return $result;
        }
        catch(PDOException $e){
          return $k;
        }
      }
      catch(PDOException $e){
        $this->_errorMsg="[query error] {$e->getMessage()}\n".print_r(debug_backtrace(),1)."\n";
        echo "Database error!\n";
        echo $this->_errorMsg;
        //exit;
        return false;
      }
    }
    else{
      $prepare=$this->prepare($query);
      if(@xgetClass($prepare)=='PDOStatement'){
        $result=$this->_query($prepare,$limit_one);
        return $result;
      }
      else
        return false;
    }
    return false;
  }
  // 【說明】new mysql(...) 時第一個執行的函式：先確認 PHP 有 pdo_mysql 擴充（Dockerfile 用 docker-php-ext-install 安裝），再呼叫 connect()。
  public function __construct($db_hostname=false,$db_port="",$db_username="",$db_password="",$db_database=""){
    if(!extension_loaded('pdo_mysql')){
      throw new Exception("[Error] pdo_mysql is not enabled.");
    }
    if($db_hostname!==false)
      $this->connect($db_hostname,$db_port,$db_username,$db_password,$db_database);
  }
  public function connect($db_hostname,$db_port,$db_username,$db_password,$db_database=""){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this){
        $this->db_hostname=$db_hostname;
        $this->db_port=$db_port;
        $this->db_username=$db_username;
        $this->db_password=$db_password;
        $this->db_database=$db_database;
        $this->last_connectionTime=0;
        $this->pdo=null;
        $this->connectToDB();
        $this->selectDB($this->db_database);
        $self=$this;
      }
    } catch (Error $e){
      //var_dump($e);
      if($e->getMessage()=='Using $this when not in object context'){
        if(self::$_instance==NULL){
          self::$_instance = new static($db_hostname,$db_port,$db_username,$db_password,$db_database);
        }
        $self=self::$_instance;
      }
      else{
        throw new Exception($e->getMessage());
      }
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
  }
  public function pdo(){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    return $self->pdo;
  }
  public function driver(){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    return $self->pdo()->getAttribute(PDO::ATTR_DRIVER_NAME);
  }
  public function getIncrementValue($database,$tableName){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    if($rs=$self->_query("select `auto_increment` from  information_schema.tables where table_schema = '{$database}' and   table_name = '{$tableName}'",1))
      return intval($rs['AUTO_INCREMENT']);
    return false;
  }
  public function getInsertID(){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    $self->connectToDB();
    return $self->pdo->lastInsertId();
  }
  // 【說明】先用 db_exists() 查 information_schema 確認資料庫存在，存在才執行 use 資料庫；不存在不會報錯，之後的查詢才會失敗。
  public function selectDB($db_database=""){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    if($db_database!="")
      if($self->db_exists($db_database)){
        $self->db_database=$db_database;
        $self->_query("use {$this->db_database}");
      }
  }
  public function getCount($sql,$bindValue=[]){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    $self->connectToDB();
    if(is_object($sql) && xgetClass($sql)=='PDOStatement'){
      $prepare=$sql;
    }
    else
      $prepare=$self->prepare($sql);
    foreach($bindValue as $key => $value)
      $prepare->bindValue($key,$value);
    if($rs=$self->_query($prepare,1)){
      return intval(reset($rs));
    }
    return -1;
  }
  public function db_exists($dbName){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    $self->connectToDB();
    $sql="select schema_name from information_schema.schemata where schema_name = '{$dbName}'";
    $result=$self->_query($sql);
    return ($result!==false) && (count($result)>0);
  }
  public function table_exists($tableName){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    $self->connectToDB();
    $sql="show tables like '{$tableName}'";
    $result=$self->_query($sql);
    return ($result!==false) && (count($result)>0);
  }
  public function column_exists($database,$table,$column){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    $self->connectToDB();
    $sql="select count(*) from information_schema.columns where table_schema='{$database}' and table_name='{$table}' and column_name='{$column}'";
    return $self->getCount($sql)>0;
  }
  // 【說明】最常用的方法。流程：prepare($sql) → 對陣列裡每一組 key=>value 呼叫 bindValue → _query() 執行並回傳結果。
  //   bindValue 綁定一個 SQL 裡沒有的占位符時，PDO 會直接丟出 HY093 例外（這裡沒有 catch，會往外丟給呼叫端）。
  public function query($sql,$bindValue=[],$limit_one=false){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    if(is_array($bindValue)){
      $prepare=$self->prepare($sql);
      foreach($bindValue as $key => $value)
        if(is_array($value)){
          $prepare->bindValue($key,$value['value'],$value['type']);
        } else {
          $prepare->bindValue($key,$value);
        }
    }
    else{
      if(count(func_get_args())==2){
        $limit_one=$bindValue;
      }
    }
    return $self->_query($prepare,$limit_one);
  }
  public function errorMsg(){
    //[self]------------------------------------------------------------------------------
    $self=NULL;
    try{
      if($this)
        $self=$this;
    } catch (Error $e){
      $self=self::$_instance;
    }
    if(!$self)
      throw new Exception("[Error] mysql object instance error\n");
    //------------------------------------------------------------------------------------
    return $self->_errorMsg;
  }
  public function __destruct(){
    $this->pdo=null;
  }
};
