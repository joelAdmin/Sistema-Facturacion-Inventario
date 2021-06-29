<?php
	namespace App\Lib;
	use App\Models\Backend\Empresa;

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;
	
    Class Functions 
    {
		public function genera_num_rango($start, $count, $digits) {
			$result = array();
			for ($n = $start; $n < $start + $count; $n++) {
			   $result[] = str_pad($n, $digits, "0", STR_PAD_LEFT);
			}
			return $result;
		 }

		 public function num_factura($valor, $digits) {
			
			$result = str_pad($valor, $digits, "0", STR_PAD_LEFT);
			return $result;
		 }

		public function generateRandomString($length = 10) {
			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$charactersLength = strlen($characters);
			$randomString = '';
			for ($i = 0; $i < $length; $i++) {
				$randomString .= $characters[rand(0, $charactersLength - 1)];
			}
			return $randomString;
		}
		public static function f_hour()
		{
			$hora= @getdate(time());
			$hora_reg=$hora["hours"].":".$hora["minutes"].":".$hora["seconds"];
				return $hora_reg;
			
		}
		Public static function renameImg($prefijo, $formato)
		{
			$codigo=$prefijo.''.rand();
			$nombreArchivo=$codigo.'.'.$formato; //para que todas la imagenes esten en el mismo formato
			return $nombreArchivo;	
		}
		public static function decimalDB($value)
		{
			$csv1 = str_replace('.','', $value);
			$csv1 = str_replace(',','.', $csv1);
			return (float) $csv1;
		}

		public static function integerDB($value)
		{
			$csv1 = str_replace('.','', $value);
			return (int) $csv1;
		}

		public static function moneda($value)
		{
			$result = number_format($value,2,',','.').' $';
			return $result;
		}

		public static function getEmpresa()
		{
			$companyconfig = Empresa::find(1);
			if(!empty($companyconfig)){
				return $companyconfig;
			}else {
				$companyconfig = new Empresa();
				return $companyconfig;
			}
			
		}

		public static function  sendMessageEmailGmail($user, $codigo, $email)
		{
			$to = $email;
			$subject  = "Recuperar clave";
			$headers  = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			
			$message = '<html>
							<head>
								<title>HTML</title>
							</head>
							<body>
								<div style="width:730px;margin:0 auto;padding:20px;border:solid 1px #f2f2f2;background:white;margin-top:180px">
									<center><img src="" style="width:300px" class="CToWUd"></center>
									<p style="text-align:center">'.trans("label.functions_2").''.$user.'</p>
									<p> '.trans("label.functions_3").' <b>'.$codigo.'</b> </p>
									<p> '.trans("label.functions_4").' 
									</p>
									<p> '.trans("label.functions_5").'</p>
									<p>'.trans("label.functions_6").'</p>
									<p>'.trans("label.functions_7").'</p>
									<div style="padding:10px;border-top:1px #111 solid;border-bottom:1px #111 solid">
										Tu equipo 
										<a href="https://message.chatastro.com/" target="_blank" >Chat astro</a>
										<div class="yj6qo"></div>
										<div class="adL"></div>
									</div>
									<div class="adL"></div>
								</div>
							</body>
						</html>';
						
			$mail = new PHPMailer(true);
			try {
					// Mail server settings
					$mail->SMTPDebug = 1; // Enable verbose debug output
					$mail->Host = 'smtp.gmail.com';//'chatastro.com'; // Specify main and backup SMTP servers
					$mail->SMTPAuth = true; // Enable SMTP authentication
					$mail->Username = 'jlama1411@gmail.com'; // SMTP username
					$mail->Password = 'La141cas'; // SMTP password
					$mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
					$mail->Port = 587;//465; // TCP port to connect to
					
					$mail->setFrom('jlama1411@gmail.com', 'Your Name');
					$mail->addAddress($to); // Add a recipient, Name is optional
					//$mail->addCC('jlama1411@gmail.com');
					//$mail->addBCC('jlama1411@gmail.com');
					//$mail->addReplyTo('chatastroc@gmail.com', 'Your Name');
					// print_r($_FILES['file']); exit;
					
					/*for ($i=0; $i < count($_FILES['file']['tmp_name']) ; $i++) { 
						$mail->addAttachment($_FILES['file']['tmp_name'][$i], $_FILES['file']['name'][$i]); // Optional name
					}*/
					
					$mail->isHTML(true); // Set email format to HTML
					
					$mail->Subject = $subject;
					$mail->Body    = $message;
					// $mail->AltBody = plain text version of your message;								
					$mail->send();	
					return true;			
			} catch (Exception $e) {
				return false;// return back()->with('error','Message could not be sent.');
			}
		}

		public static function  sendMessageEmail($user, $codigo, $email)
		{
			$to = $email;
			$subject  = "Recuperar clave";
			$headers  = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			
			$message = '<html>
							<head>
								<title>HTML</title>
							</head>
							<body>
								<div style="width:730px;margin:0 auto;padding:20px;border:solid 1px #f2f2f2;background:white;margin-top:180px">
									<center><img src="" style="width:300px" class="CToWUd"></center>
									<p style="text-align:center">'.trans("label.functions_2").''.$user.'</p>
									<p> '.trans("label.functions_3").' <b>'.$codigo.'</b> </p>
									<p> '.trans("label.functions_4").' 
									</p>
									<p> '.trans("label.functions_5").'</p>
									<p>'.trans("label.functions_6").'</p>
									<p>'.trans("label.functions_7").'</p>
									<div style="padding:10px;border-top:1px #111 solid;border-bottom:1px #111 solid">
										Tu equipo 
										<a href="https://message.chatastro.com/" target="_blank" >Chat astro</a>
										<div class="yj6qo"></div>
										<div class="adL"></div>
									</div>
									<div class="adL"></div>
								</div>
							</body>
						</html>';
						
			$mail = new PHPMailer(true);
			try {
					// Mail server settings
					$mail->SMTPDebug = 1; // Enable verbose debug output
					$mail->Host = 'jlssystem.com'; // Specify main and backup SMTP servers
					$mail->SMTPAuth = true; // Enable SMTP authentication
					$mail->Username = 'info@jlssystem.com'; // SMTP username
					$mail->Password = 't9mWk%28'; // SMTP password
					$mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
					$mail->Port = 465; // TCP port to connect to
					
					$mail->setFrom('info@jlssystem.com', 'Info');
					$mail->addAddress($to); // Add a recipient, Name is optional
					
					
					$mail->isHTML(true); // Set email format to HTML
					
					$mail->Subject = $subject;
					$mail->Body    = $message;
					// $mail->AltBody = plain text version of your message;								
					$mail->send();	
					return true;			
			} catch (Exception $e) {
				return false;// return back()->with('error','Message could not be sent.');
			}
		}

		public static function f_random($longitud)
		{ 
		}

		public static function getSumarDia()
		{
			$fecha_actual = date("Y-m-d");
			return  date("Y-m-d",strtotime($fecha_actual."+ 15 days")); 
		}
    }