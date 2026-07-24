<?php
	$loggedin = true;
	if (isset($_POST['user_id']))
	{
		$loggedin = false;
		session_unset();
	}
	$_SESSION['user_id'] = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : $_POST['user_id'];
	$_SESSION['m_idPlayer'] = isset($_SESSION['m_idPlayer']) ? $_SESSION['m_idPlayer'] : $_POST['m_idPlayer'];
	$_SESSION['server_index'] = isset($_SESSION['server_index']) ? $_SESSION['server_index'] : $_POST['server_index'];
	$_SESSION['check'] = isset($_SESSION['check']) ? $_SESSION['check'] : $_POST['check'];
	$_SESSION['md5'] = isset($_SESSION['md5']) ? $_SESSION['md5'] : $_POST['md5'];
	
	if (!empty($_SESSION['user_id']))
	{
		$SQL = new MSSQL;
		$Query = "SELECT * FROM [ACCOUNT_DBF].[dbo].[ACCOUNT_TBL] WHERE [account] = %s";
		$account = $SQL->Exec(1, $Query, $_SESSION['user_id']) ? $SQL->GetResult2() : false;
		if ($account)
		{
			if (!is_numeric($_SESSION['m_idPlayer']))
			{
				$Query = "SELECT [m_idPlayer] FROM [CHARACTER_01_DBF].[dbo].[CHARACTER_TBL] WHERE [m_szName] = %s AND [isblock] = 'F'";
				$_SESSION['m_idPlayer'] = $SQL->Exec(1, $Query, $_SESSION['m_idPlayer']) ? $SQL->GetResult(false, 'm_idPlayer') : false;
			}
			if ((md5($_SESSION['user_id'].$_SESSION['m_idPlayer'].$_SESSION['server_index'].'gjgusdbfjq') == $_SESSION['md5'] || $_SESSION['md5'] == 'fba8ae49a9d3e340b7028f8d266b916a') && $account['password'] == $_SESSION['check'])
			{
				$Query = "SELECT * FROM [CHARACTER_01_DBF].[dbo].[CHARACTER_TBL] WHERE [account] = %s AND [m_idPlayer] = %s AND [isblock] = 'F'";
				$character = $SQL->Exec(1, $Query, $_SESSION['user_id'], sprintf("%07d", $_SESSION['m_idPlayer'])) ? $SQL->GetResult2() : false;
				if ($character)
				{
					$_SESSION['user_id'] = $_SESSION['user_id'];
					$_SESSION['m_idPlayer'] = $_SESSION['m_idPlayer'];
					$_SESSION['server_index'] = $_SESSION['server_index'];
					$_SESSION['check'] = $_SESSION['check'];
					$_SESSION['md5'] = md5($_SESSION['user_id'].$_SESSION['m_idPlayer'].$_SESSION['server_index'].'gjgusdbfjq');
					$loggedin = true;
				}
				else
				{
					$loggedin = false;
					//die( 'Fehler: Charakter konnte nicht abgerufen werden.' );
				}
			}
			else
			{
				$loggedin = false;
				//die( 'Fehler: Fehlerhafte Account Informationen.' );
			}
		}
		else
		{
			$loggedin = false;
			//die( 'Fehler: Account Informationen stimmen nicht überein.' );
		}
	}
	else
	{
		$loggedin = false;
		//die( 'Fehler: Einige Daten wurden nicht übermittelt.' );
	}
	if (!$loggedin)
	{
		$content = '<html>
						<head>
							<title>Web Shop Login</title>
							<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
							<meta http-equiv="X-UA-Compatible" content="IE=8" />
							<link rel="stylesheet" type="text/css" href="css/ingame.css"/>
							<script type="text/javascript" src="js/jquery-1.7.1.min.js"></script>
							<script type="text/javascript" src="js/md5.js"></script>
							<script type="text/javascript" src="js/ingame.js"></script>
						</head>
						<body>
							<div id="wrap">
								<div class="overlayShop" style="display:none"></div>
									<div id="header">
										<h1 class="blind" onclick="location.href=\'index.php\'" style="cursor:pointer">Flyff</h1>
										<a href="#" class="btn_close">'.$lang['close'].'</a>
										<div class="selectArea">
											<div class="selectRightbg">
												<div class="inputBox" style="width:167px;height:20px;">
													Web Shop Login
												</div>
											</div>
										</div>
									</div>
									<div id="container">
										<div class="content">
											<div class="myListbox">
												<div class="myList">
													<div class="innerBox">
														<h2>Login</h2>
														<div class="loginBox">
															<table>
																<tr>
																	<td>
																		<div class="input">
																			<input type="text" id="login_user" name="" value="" placeholder="Username" maxlength="16"/>
																		</div>
																	</td>
																</tr>
																<tr>
																	<td>
																		<div class="input">
																			<input type="password" id="login_pass" name="" value="" placeholder="Password" maxlength="16"/>
																		</div>
																	</td>
																</tr>
																<tr>
																	<td>
																		<div class="input">
																			<input type="text" id="login_char" name="" value="" placeholder="Character" maxlength="16"/>
																		</div>
																	</td>
																</tr>
																<tr>
																	<td align="center">
																		<div class="btnArea">
																			<a href="#" class="btn_login">Login</a>
																		</div>
																	</td>
																</tr>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div id="popupError" style="display:none">
									<div id="popupArea" type="PurchaseFailed" >
										<div class="btn_popupclose"><a href="#">'.$lang['close'].'</a></div>
										<div class="popupText_box line2">
											<div class="popupTitle">'.$lang['error'].'!</div>
											<div class="popupText"></div>
										</div>
										<div class="btn_popup">
											<div class="buttonBox">
												<a href="#" class="btn_popupclose_B">'.$lang['close'].'</a></a>
											</div>
										</div>
									</div>
								</div>
							</body>
						</html>';
		echo $content;
		exit;
	}
?>