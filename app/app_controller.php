<?php
//if($_SERVER['SERVER_ADDR']=='192.168.1.60'){
if (version_compare(PHP_VERSION, '5.2.0', '<')) {
	require_once APP . "vendors/JSON.php";
	function json_encode($input){
		$json = new Services_JSON();
		return $json->encode($input);
	}
	
	function json_decode($input){
		$json = new Services_JSON();
		return $json->decode($input);
	}
}

App::import('Sanitize');
//    ./../cake/console/cake bake //view all
//find /var/www/disa/app/views -name \*.ctp -exec sed -i "s/Enviar/Grabar/g" {} \;

//find /var/www/disa/app/views -name \*.ctp -exec sed -i "s/Are you sure you want to delete/Esta seguro de querer eliminar/g" {} \;
/*
Page %page% of %pages%, showing %current% records out of %count% total, starting on record %start%, ending on %end% 
Pagina %page% de %pages%, mostrando %current% filas de un total de %count%

find /var/www/disa/app/views -name \*.ctp -exec sed -i "s/Page %page% of %pages%, showing %current% records out of %count% total, starting on record %start%, ending on %end%/Pagina %page% de %pages%, mostrando %current% filas de un total de %count%/g" {} \;

*/
//Configure::write('debug',2);
class AppController extends Controller {
	var $helpers = array('Html','Form','Ajax','Javascript','Session');      
	var $components = array('RequestHandler',"Session",'Cookie');//
	var $menu_items;
	var $additional_menu_links = '';
	var $redirect_url = null;
	var $javascripts = array();
	public $perm_filters = array();
	private $perm_relations = array();
	private $exclude_actions = array();
	private $perm_custom_key = false;


	function beforeFilter(){
		//Registry::set('controller',$this);
		ClassRegistry::addObject('controller',$this);

		Configure::write('registros_fotos',APP."/../files/foto_personal/");
		
		Credentials::session_connect($this->Session);//$this->Cookie);
		
		$new_params = array();
		$params = $this->params['url'];
		if(!empty($this->params['form']))$params = $this->params['form']; 
		unset($params['url']);
		foreach($params as $key => $value){
			if(is_array($value))continue;
			$new_params[str_replace('amp;','',$key)] = $value; 			
		}
		$this->params['get_params'] =  $new_params;

		/*
		Configure::write('debug',2);
		App::import('Model','Installer');
		require_once APP . "migrations/installer.php";
		$migration = new SystemInstaller();
		$migration->test6();*/
		

		$tmp = $this->params["url"];
		unset($tmp["url"]);
		$this->params["url_filtered"] = $tmp;
		
		App::import('Model','Query');
		App::import('Model','Registro');
		$this->Registro = new Registro();
		//$this->Cookie->name = 'zentral_cookie';		
		//$this->_setLanguage();

		Query::singleton();
		Query::squery('select 1');


		
			
		if($this->RequestHandler->isAjax())Configure::write('debug',0);
		
		//$this->Session->write('test','123');
		//echo $this->Session->read('test');
		//Credentials::setSessionObject($this->Session);
		
		//$this->load_system_values();
		//$this->load_credentials();
		$this->load_restrictions();

		if(Credentials::hasCredentials()==false){
					if($this->params['controller'] != 'authentication'){
						$this->redirect(array('controller'=>'authentication','action'=>'login'));
						exit;
					}
		}
	}
	/*
	function beforeRender(){
		$this->set('javascripts_includes',$this->javascripts);
	}*/

	function _deny_access_message(){
		if($this->RequestHandler->isAjax()){
			$this->renderJson(array("error"=>1,"validation_errors"=>__('You don\'t have permissions to perform that action', true)));	
		} else {
			$this->Session->setFlash(__('You don\'t have permissions to perform that action', true),'default',array('class'=>'box_warning'));
			//var_dump($this->referer());exit;
			//$this->redirect($this->referer());
			$this->redirect(array('controller'=>'pages','action'=>'empty'));			
		}
		exit;		
	}
	

/*	
admin_access
report_access
tool_access
user_access
extensions_access
*//*
	function load_restrictions2(){
		if($this->params['controller']!='application'&&
		$this->params['controller']!='installation'&&
		$this->params['controller']!='authentication'&&
		$this->params['controller']!='pages')
		{
			if($this->RequestHandler->isAjax())return true;
			
			switch($this->params['controller']){
				case 'tools':
					if(Credentials::can('tool_access')==false){
						$this->_deny_access_message();
					}
					break;
				case 'users':
				case 'areas':
				case 'phones':
					if($this->params['action']=='detail' ||
						$this->params['action']=='search' ||
						$this->params['action']=='detail_general')
					{
						if(Credentials::can('report_access')==false){
							$this->_deny_access_message();
						}						
						break;
					} else {

						if(Credentials::can('user_access')==false){
							$this->_deny_access_message();
						}
						break;	
					}				
				case 'reports':
					if(Credentials::can('report_access')==false){
						$this->_deny_access_message();
					}				
					break;
				case 'recordings':
				case 'moh':
				case 'ivr':
				case 'voice_notifications':
					if(Credentials::can('extensions_access')==false){
						$this->__deny_access_message();
					}				
					break;					
				default:
					if(Credentials::can('admin_access')==false){
						$this->__deny_access_message();
					}					
					break;
			}

		}
	}
*/
	function load_restrictions(){
		

		$definiciones = array();

		$definiciones = array();


		if(Credentials::hasCredentials()){
				$role = Credentials::get("__credentials.Login.role_id");
				if($role == 1){ // permiso para todo

				}elseif($role == 2){ //supervisor

				}elseif($role == 3){ //solo consulta
					if(in_array($this->params['controller'],array('organos','campos','logins'))){
						$this->flash("Acceso denegado.","error");					
						$this->redirect(array('controller'=>'registros','action'=>'index'));
						exit;
					}

					if(in_array($this->params['action'],array('edit','delete','add'))){
						$this->flash("Acceso denegado.","error");					
						$this->redirect(array('controller'=>'registros','action'=>'index'));
						exit;
					}

				}elseif($role == 4){ //ingresa registros
					if(in_array($this->params['controller'],array('organos','campos','logins'))){
						$this->flash("Acceso denegado.","error");					
						$this->redirect(array('controller'=>'registros','action'=>'index'));
						exit;
					}

					if(in_array($this->params['action'],array('edit','delete','add'))){
						$this->flash("Acceso denegado.","error");					
						$this->redirect(array('controller'=>'registros','action'=>'index'));
						exit;
					}
				}

		}
	}
	
	function _setLanguage() {

		if (isset($this->params['language']))
		{
			$default_lang = $this->params['language'];
			// TODO: make sure lang is correct
			$this->Cookie->write('lang', $this->params['language'], 3600*24*20);
			Configure::write('Config.language', $default_lang);
		} else { 
			
			$default_lang = $this->Cookie->read('lang');
			if(empty($default_lang))
			{
				$default_lang = Configuration::get('default_language');
				$this->Cookie->write('lang', $default_lang, 3600*24*20);
				Configure::write('Config.language', $default_lang);
			} else {		
				$this->Cookie->write('lang', $default_lang,3600*24*20);
				Configure::write('Config.language', $default_lang);
			}
		}

		define('CURRENT_LANG',$default_lang);
		define('APP_BASE_URL',Router::url('/', true));
		define('APP_BASE_URL_LANG',Router::url('/', true).CURRENT_LANG);

	}	

	
	function load_system_values(){
		//Configure::write('system.enable_guest',1);

		Configure::write('system.automatic_generate',DEFAULT_AUTOMATIC_GENERATE);
		Configure::write('system.automatic_reload',DEFAULT_AUTOMATIC_RELOAD);
		
		$ami_vars = parse_ini_file(APP.'config/localconfig/ami.ini');
		foreach($ami_vars as $key => $value){
			Configure::write('system.'.$key,$value);
		}
		
		//Configure::write('asterisk.conf_prefix','');
		Configure::write('asterisk.originate_context','local');	
		
		$tmp = file_get_contents(APP.'config/enable_guest.txt');
		$tmp = ($tmp=='1') ? 1 : 0 ; 
		Configure::write('system.enable_guest',0);

		$db = new DATABASE_CONFIG();
		Configure::write('system.db',$db->default);
		
		//Configure::write('system.server_ip','localhost');
		//Configure::write('system.ami_user','ami_admin');
		//Configure::write('system.ami_pass','123456');
		/*
		$system =& ClassRegistry::init('SystemValue');
		$system = $system->find(); 
		
		if(!empty($system)){
			foreach($system as $row){
				$temp[$row['name']] = $row['value'];
			}
		}
		*/
	}
	


	function draw_errors(){
		$output = '';
		$args = func_get_args();
		foreach($args as $model){
			$output .= $model->draw_errors(array('header'=>false));
		}
		if(!empty($output)){
			return '<div class="form-error-title">'.__('The following errors happened',true).' : </div>'.$output;
		}		
		return '';
	}
	    
    function get_errors($in){
    	$output = '';
    	foreach($in as $errors){
			if(is_array($errors)){
				foreach($errors as $sub_error){
					$output .= '<div class="error-message">'.$sub_error."</div>";
				}
			} else { 
				$output .= '<div class="error-message">'.$errors."</div>";
			}
		}
		return $output;
    }
    
    function get_fields($file){
		$fields = array();
		$content = file_get_contents($file);
		$content = str_replace("\r",'',$content);
		$content = explode("\n",$content);
		foreach($content as $line){
			if( strpos($line,'=') !== false ){
				$temp = explode('=',$line);
				$fields[trim($temp[0])] = trim($temp[1]);
			}else {
				if(!empty($line))$fields[trim($line)] = '';
			}
		}
		return $fields;
	}
    
    /* function to set multiple flash messages.
     * available types: box_notice,box_error,box_warning,box_success
     * how to use:
     * $this->_flash(__('Hello World',true));
     * $this->_flash(__('Hello World',true),'box_error');
     */

	function _flash($message,$type='notice') {
		if(strpos($message,"could not be saved") !== false ){
			$message = "No se pudieron guardar los datos.";
			$type = "error";
		}elseif(strpos($message,"has been saved") !== false ){
			$message = "El formulario ha sido guardado.";
			$type = "success";
		}elseif(strpos($message,"was not deleted") !== false ){
			$message = "No se pudo eliminar el registro.";
			$type = "error";
		}elseif(strpos($message,"deleted") !== false ){
			$message = "Se elimino el registro.";
			$type = "success";
		}

    	$messages = (array)$this->Session->read('Message.multiFlash');
        $messages[] = array('message'=>$message, 'layout'=>'default', 'class'=>$type,'params'=>array('class'=>$type));
        $this->Session->write('Message.multiFlash', $messages);
    }

	function renderJson($str){
		Configure::write('debug',0);
		$this->set('string_content',json_encode($str));
		$this->render('/elements/empty',null);
	}
	
	function renderAjax($str){
		Configure::write('debug',0);
		$this->set('string_content',$str);
		$this->render('/elements/empty',null);		
	}
    
    function redirect($url, $status = null, $exit = true) {
		if(defined('SIMPLE_TEST')){
			$this->redirect_url = $url;
			$this->autoRender = false;
			return;
		}    	
		//$url['language'] = CURRENT_LANG;
		parent::redirect($url,$status,$exit);
	}

	function log($msg,$type = LOG_ERROR,$file = false,$line = false){
		if($file !== false && $line !== false)
			$msg = $msg.' in ['.$line.', line '.$line.']';
		
		parent::log($msg,$type);
	}


}


class Credentials{
	static $session;
	
	static $session_obj;
	
	function can($action, $__set_permissions_hack = false)
    {
    	static $_permissions;
    	
    	if($__set_permissions_hack != false){
    		$_permissions = $__set_permissions_hack;
    		return true;
    	} 
    	
    	if(@array_key_exists('admin_access', $_permissions)) return true;
    	if(@array_key_exists($action, $_permissions)) return true;
        if( @$_SESSION['__credentials']['is_admin'] == 1 ) return true;
        //if(!isset($_SESSION['__permissions'])) return false;
        return false;
    }
    
   	function canDo($action,$controller = null, $__set_permissions_hack = false)
    {
    	static $_permission;
    	if($__set_permissions_hack != false){
    		$_permission = $__set_permissions_hack;
    		return true;
    	}
    	//var_Dump('---------',$_permission,$action);
    	
    	if(Credentials::get('__credentials.is_admin'))return true;

		if($controller !== null){
			$uperms = Credentials::getPerms();
			if(isset($uperms[$controller])){
				if($uperms[$controller]['value'] >= $action)return true;
			}
			if(strpos($controller,'/')!==false){
				$parts = explode('/',$controller);
				if(isset($uperms[$parts[0]])){
					if($uperms[$controller]['value'] >= $action)return true;
				}
			}
			return false;		
		}

		
    	
    	if($_permission == 0)return false;
    	if($_permission >= $action)return true;
        return false;
    }
    
    
    function setPerms($value,$expire = null){
    	return Credentials::$session->write('perms',gzdeflate(serialize($value),5),$expire);	
    }
    
    function getPerms(){
    	return unserialize(gzinflate(Credentials::$session->read('perms')));
    }
    
    function session_connect($session){
    	//var_dump($session);
     	Credentials::$session = $session;
    }
    
      function setSessionObject($session_obj){
     	Credentials::$session_obj = $session_obj;
    }
    
    function setCredentials($data){
    	$_SESSION[$data];
    }
    
    function set($field,$value,$expire = null){
    	return Credentials::$session->write($field,$value,$expire);
	}
    
    function get($field){
    	return Credentials::$session->read($field);
	}
	
	function hasCredentials(){
		if(empty(Credentials::$session))return false;
		//return false;
		$value = Credentials::$session->read('logged_in');
		if(empty($value))
			return false;
		
	/*	$now = time();
		$last = Credentials::$session->read('last_activity');
		if(Credentials::get('remember_me') && (($now-$last) > LOGIN_TIMEOUT_RM)){
			return false;
		} else if(($now-$last) > LOGIN_TIMEOUT){
			return false;
		}*/
		/*
		if(!Credentials::get('remember_me')){
			Credentials::set('perms',$acl->perms,$time);
			Credentials::set('logged_in',1,$time);
			Credentials::set('__credentials',$result,$time);
			Credentials::set('last_activity',time(),$time);
		}
*/
		return true;
	}
}

function dev_dump($var){
	ob_start();
	var_dump($var);
	$c = ob_get_contents();
	ob_end_clean();
	return $c;
}

function array_cpval2key($v){
	$r = array_combine($v,$v);
	return $r;
}

?>
