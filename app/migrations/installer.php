<?php
/*
 * Created on 14/09/2011
 */

/*ADO DATATYPES 
  C:  Varchar, capped to 255 characters.
  X:  Larger varchar, capped to 4000 characters (to be compatible with Oracle). 
  XL: For Oracle, returns CLOB, otherwise the largest varchar size.

  C2: Multibyte varchar
  X2: Multibyte varchar (largest size)

  B:  BLOB (binary large object)

  D:  Date (some databases do not support this, and we return a datetime type)
  T:  Datetime or Timestamp accurate to the second.
  TS: Datetime or Timestamp supporting Sub-second accuracy.
       Supported by Oracle, PostgreSQL and SQL Server currently. 
       Otherwise equivalent to T.

  L:  Integer field suitable for storing booleans (0 or 1)
  I:  Integer (mapped to I4)
  I1: 1-byte integer
  I2: 2-byte integer
  I4: 4-byte integer
  I8: 8-byte integer
  F:  Floating point number
  N:  Numeric or decimal number
  
EJEMPLOS:  
  flds = "
  event_id I(11) NOTNULL AUTOINCREMENT PRIMARY,
  event_type I(4) NOTNULL  INDEX idx_evt,
  event_start_date T DEFAULT NULL INDEX id_esd,
  event_end_date T DEFAULT '0000-00-00 00:00:00' INDEX id_eted,
  event_parent I(11) UNSIGNED NOTNULL DEFAULT 0 INDEX id_evp,
  event_owner I(11) DEFAULT 0 INDEX idx_ev1,
  event_project I(11) DEFAULT 0 INDEX idx_ev1,
  event_times_recuring I(11) UNSIGNED NOTNULL DEFAULT 0,
  event_icon C(20) DEFAULT 'obj/event',
  event_description X
";

 * */

class SystemInstaller extends Installer{
 
 	function test(){
	//	$this->addColumn('permissions',' left C(255) NOT NULL');
 	//	

            

	  	$this->createTable('organos', 
	            'id,
				nombre(200),
				lft I,
				rght I,
				estado I,
				parent_id I  DEFAULT NULL,
				created datetime,	
				modified datetime'
	    );	
	
	  	$this->createTable('cargos', 
	            'id,
				nombre(200),
				parent_id  I  DEFAULT NULL,
				created datetime,	
				estado I,
				modified datetime'
	    );	
 
	  	$this->createTable('profesiones', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('grupo_ocupacional', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('nivel_ocupacional', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('tipo_personal', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('estado_civil', 
	            'id,
				nombre(200),
				created datetime,	
				modified datetime'
	    );

	  	$this->createTable('condiciones', 
	            'id,
				nombre(200),
				estado I,
				tipo_personal_id I DEFAULT NULL,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('capacitaciones', 
	            'id,
				registro_id,
				tipo_capacitacion_id,
				nombre(200),
				archivo(100),
				horas_academicas I,
				creditos I,
				fecha date,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('tipo_capacitaciones', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('documentos', 
	            'id,
				nombre(200),
				nro_ficha(100),
				fecha date,
				archivo(100),
				cat_documento_id,
				tipo_documento_id,
				registro_id,
				created datetime,	
				modified datetime'
	    );	 

	  	$this->createTable('tipo_documentos', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );
	  	$this->createTable('cat_documentos', 
	            'id,
				nombre(200),
				estado I,
				created datetime,	
				modified datetime'
	    );	 	

	 $taboptarray = array('constraints' => ',FOREIGN KEY (tipo_personal_id) REFERENCES tipo_personal (id),
											FOREIGN KEY (grupo_ocupacional_id) REFERENCES grupo_ocupacional (id),
											FOREIGN KEY (nivel_ocupacional_id) REFERENCES nivel_ocupacional (id),
											 FOREIGN KEY (estado_civil_id) REFERENCES estado_civil (id),
											FOREIGN KEY (cargo_id) REFERENCES cargos (id),
											 FOREIGN KEY (profesion_id) REFERENCES profesiones (id),
											FOREIGN KEY (organo_id) REFERENCES organos (id),
											FOREIGN KEY (condicion_id) REFERENCES condiciones (id)');

	  	$this->createTable('registros', 
	            'id,
			    nro_ficha(200),
				nombres(200),
				apellido_materno(200),
				apellido_paterno(200),
				fecha_nacimiento date,
				fecha_fallecimiento date,
				dni(30),
				ruc(30),
				sexo(1),
				domicilio(200),
				telefono(200),
				celular(200),
				email(200),

				estado_civil_id,
				tipo_personal_id,
				grupo_ocupacional_id,
				nivel_ocupacional_id,

				ubigeo_id,

				organo_id,
				cargo_id,
				profesion_id,
				condicion_id,
				created datetime,	
				modified datetime',$taboptarray
	    );	 
 	}

	function test2(){

	  	$this->createTable('roles', 
	            "id,
			    nombre(200),
				codigo(100)"   );	

		 $taboptarray = array('constraints' => ',FOREIGN KEY (registro_id) REFERENCES registros (id),
												FOREIGN KEY (role_id) REFERENCES roles (id)');
		//CONSTRAINTS 'FOREIGN KEY REFERENCES registro (id)'
	  	$this->createTable('logins', 
	            "id,
			    registro_id,
			    role_id,
				username(100),
				password(100),
				login_status I,
				last_ip(100),
				created datetime,	
				modified datetime", $taboptarray
	    );
	}

	function test3(){
	  	$this->addColumn("registros","generic1(250)");
	  	$this->addColumn("registros","generic2(250)");
	  	$this->addColumn("registros","generic3(250)");
	  	$this->addColumn("registros","generic4(250)");
	  	$this->addColumn("registros","generic5(250)");


		 $taboptarray = array('constraints' => ',FOREIGN KEY (registro_id) REFERENCES registros (id),
												FOREIGN KEY (condicion_id) REFERENCES condiciones (id),
												FOREIGN KEY (organo_id) REFERENCES organos (id),
												FOREIGN KEY (tipo_personal_id) REFERENCES tipo_personal (id),
												FOREIGN KEY (autor_id) REFERENCES registros (id),
												FOREIGN KEY (cargo_id) REFERENCES cargos (id)  ');	

	  	$this->createTable('movimientos', 
	            "id,
			    registro_id,
				organo_id,
				cargo_id,
				tipo_personal_id integer null index,	
				condicion_id integer null index,
				completado I,
				autor_id,
			    fecha_inicio date,
				fecha_fin date,
				archivo(100),
				
				created datetime,
				modified datetime
				", $taboptarray
	    );	

	 $taboptarray = array('constraints' => ',FOREIGN KEY (tipo_personal_id) REFERENCES tipo_personal (id),

											FOREIGN KEY (grupo_ocupacional_id) REFERENCES grupo_ocupacional (id),
											FOREIGN KEY (nivel_ocupacional_id) REFERENCES nivel_ocupacional (id),
											 FOREIGN KEY (estado_civil_id) REFERENCES estado_civil (id),
											FOREIGN KEY (cargo_id) REFERENCES cargos (id),
											 FOREIGN KEY (profesion_id) REFERENCES profesiones (id),

											FOREIGN KEY (organo_id) REFERENCES organos (id),
											FOREIGN KEY (autor_id) REFERENCES registros (id),
											FOREIGN KEY (registro_id) REFERENCES registros (id),
											FOREIGN KEY (condicion_id) REFERENCES condiciones (id)');

	  	$this->createTable('historial', 
	            'id,
			    nro_ficha(200),

				nombres(200),
				apellido_materno(200),
				apellido_paterno(200),
				fecha_nacimiento date,
				fecha_fallecimiento date,

				dni(30),
				ruc(30),
				sexo(1),
				domicilio(200),
				telefono(200),
				celular(200),

				email(200),

				generic1(250),
				generic2(250),
				generic3(250),
				generic4(250),
				generic5(250),


				estado_civil_id,
				tipo_personal_id,
				grupo_ocupacional_id,
				nivel_ocupacional_id,


				organo_id,
				cargo_id,

				registro_id,
				autor_id,

				ubigeo_id,

				profesion_id,
				condicion_id,
				created datetime
				',$taboptarray
	    );	 


	  	$this->createTable('campos', 
	            "id,
			    original(100),
				campo_alias(100),
				tabla(100),
				estado I,
				created datetime,
				modified datetime");	

	}

	function test4(){
	  	$this->createTable('areas', 
	            "id,
			    nombre(100),
				created datetime,
				modified datetime");

	  	$this->addColumn("grupo_ocupacional","lft I");
	  	$this->addColumn("grupo_ocupacional","rght I");
	  	$this->addColumn("grupo_ocupacional","estado I");
	  	$this->addColumn("grupo_ocupacional","parent_id integer null index"); 

	  	$this->createTable('dependientes', 
	            "id,
				registro_id,
			    ap_paterno(100),
			    ap_materno(100),
			    nombres(100),
			    dni(20),
				sexo(10),
				estado_civil(40),
				fecha_nac date,
				relacion(50),				
				created datetime,
				modified datetime");

	  	$this->addColumn("registros","area_id");
	  	$this->addColumn("registros","grado(50)");
	  	$this->addColumn("registros","condicion_fecha date");
	  	$this->addColumn("registros","sangre(20)");

	  	$this->addColumn("registros","especialidad(50)");
	  	$this->addColumn("registros","colegiatura(100)");
	  	$this->addColumn("registros","resolucion_nro(100)");
	  	$this->addColumn("registros","resolucion_fecha date");
	  	$this->addColumn("registros","carnet_seguro(100)");
	  	$this->addColumn("registros","formacion(100)");
	  	$this->addColumn("registros","fecha_ipss date");

	  	$this->addColumn("registros","nro_capacitaciones I");
	  	$this->addColumn("registros","total_creditos I");
	  	$this->addColumn("registros","horas_tardanzas I");
	  	$this->addColumn("registros","nro_pro_admins I");
	  	$this->addColumn("registros","faltas_injus I");
	  	$this->addColumn("registros","permisos_particulares I");

	  	$this->addColumn("registros","horas_academicas I");


	  	$this->addColumn("historial","area_id");
	  	$this->addColumn("historial","grado(50)");
	  	$this->addColumn("historial","condicion_fecha date");
	  	$this->addColumn("historial","sangre(20)");

	  	$this->addColumn("historial","especialidad(50)");
	  	$this->addColumn("historial","colegiatura(100)");
	  	$this->addColumn("historial","resolucion_nro(100)");
	  	$this->addColumn("historial","resolucion_fecha date");
	  	$this->addColumn("historial","carnet_seguro(100)");
	  	$this->addColumn("historial","formacion(100)");
	  	$this->addColumn("historial","fecha_ipss date");

	  	$this->addColumn("historial","nro_capacitaciones I");
	  	$this->addColumn("historial","total_creditos I");
	  	$this->addColumn("historial","horas_tardanzas I");

	  	$this->addColumn("historial","nro_pro_admins I");
	  	$this->addColumn("historial","faltas_injus I");
	  	$this->addColumn("historial","permisos_particulares I");

	  	$this->addColumn("historial","horas_academicas I");

	}


	function test5(){
	  	$this->createTable('vacantes', 
	            "id,
			    area_id,
			    organo_id,
				completado I,
				saliente_id integer null index,
				ingresante_id integer null index,
				created datetime,
				modified datetime");	
	
	  	$this->createTable('movs', 
	            "id,
			    registro_id,
				origen_condicion_id integer null index,	
				condicion_id integer null index,
				autor_id integer null index,

				completado I,

			    fecha_inicio date,
				fecha_fin date,

				archivo(100),
				nro_documento(100),
				
				created datetime,
				modified datetime
				");	
	}

	function test6(){
	  	$this->addColumn("tipo_documentos","lft I");
	  	$this->addColumn("tipo_documentos","rght I");
	  	$this->addColumn("tipo_documentos","estado I");
	  	$this->addColumn("tipo_documentos","parent_id integer null index"); 

		$this->addColumn("registros","ingreso_lab_fecha date");
	  	$this->addColumn("registros","cese_fecha date");
	  	$this->addColumn("registros","resolucion_oficina date");

	  	$this->addColumn("historial","resolucion_oficina date");
		$this->addColumn("historial","ingreso_lab_fecha date");
	  	$this->addColumn("historial","cese_fecha date");

	  	$this->addColumn("documentos","fecha_oficina date");

	  	$this->addColumn("movimientos","fecha_doc date");
	  	$this->addColumn("movimientos","fecha_oficina date");
	  	$this->addColumn("movimientos","nro_documento(100)");

	  	$this->addColumn("movimientos","final_condicion_id integer null");
	  	$this->addColumn("movimientos","final_organo_id integer null");

	}

/*

ALTER TABLE  `capacitaciones` ADD  `fecha_oficina` DATE NOT NULL ,
ADD  `institucion` VARCHAR( 200 ) NOT NULL ,
ADD  `tipo_institucion` VARCHAR( 100 ) NOT NULL

ALTER TABLE  `registros` ADD  `archivo_nombramiento` VARCHAR( 100 ) NOT NULL ,
ADD  `factor_rh` VARCHAR( 20 ) NOT NULL ,
ADD  `instituto_educativo` VARCHAR( 150 ) NOT NULL ,
ADD  `fecha_titulo` DATE NOT NULL ,
ADD  `aseguradora` VARCHAR( 100 ) NOT NULL

ALTER TABLE  `organos` ADD  `tipo` INT NOT NULL
  
UPDATE organos SET tipo = 1 WHERE id IN (1);  		 //direccion
UPDATE organos SET tipo = 2 WHERE id IN (2,3,4,11);  //red
UPDATE organos SET tipo = 3 WHERE id IN (5,9,13,20,21,29,30,31,32);//distrito
UPDATE organos SET tipo = 4 WHERE id IN (17,18,19,22,23,24,25,26,27,28,33,34,35,36,37,38,39,40);		//microred
UPDATE organos SET tipo = 5 WHERE id NOT IN (1,2,3,4,11,5,9,13,20,21,29,30,31,32,17,18,19,22,23,24,25,26,27,28,33,34,35,36,37,38,39,40);//establecimiento

ALTER TABLE  `registros` ADD  `regimen` VARCHAR( 100 ) NOT NULL
ALTER TABLE  `registros` ADD  `nro_hijos` INT NOT NULL

ALTER TABLE  `documentos` ADD  `descripcion` VARCHAR( 200 ) NOT NULL ,
ADD  `institucion` VARCHAR( 200 ) NOT NULL
*/
 	
 	function down_1(){
 		//$this->dropTables('users', 'user_addres_books' ,
 	}

	function testdata(){
		App:import("Model","Test");
		$test = new Test();

		$datatest = array(
			array("nombre"=>""),
			array("nombre"=>""),
			array("nombre"=>"")
		);

		foreach($datatest as $item){
			$test->save($item);
			$test->id = null;
		}





		
	}
		

} 

/*
CREATE TABLE organos (
    id INTEGER(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    parent_id INTEGER(10) DEFAULT NULL,
    lft INTEGER(10) DEFAULT NULL,
    rght INTEGER(10) DEFAULT NULL,
    name VARCHAR(255) DEFAULT '',
    PRIMARY KEY  (id)
);
*/
?>
