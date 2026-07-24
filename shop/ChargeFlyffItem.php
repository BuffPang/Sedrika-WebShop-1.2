<?php
	require_once( 'include/config.php' );
	require_once( 'include/class/class.dpsrvr.php' );
	
	$return = 0;
	$SQL = new MSSQL;
	$DPSrvr = new CDPSrvr;
	$Query = "SELECT [cash] FROM [ACCOUNT_DBF].[dbo].[ACCOUNT_TBL] WHERE [account] = %s";
	$cash = $SQL->Exec(1, $Query, $_SESSION['user_id']) ? $SQL->GetResult(false, 'cash') : false;
	if ($cash)
	{
		$Query = "SELECT * FROM [HOMEPAGE_DBF].[dbo].[DONATE_SHOP_TBL] WHERE [SEQ] = %s AND [dwSale] = 1";
		$result = $SQL->Exec(1, $Query, $_GET['itemid']) ? $SQL->GetResult2() : false;
		if ($result && $result['dwCost'] <= $cash)
		{
			$Query = "SELECT [Index], [szName], [szIcon], [szCommand] FROM [ITEM_DBF].[dbo].[ITEM_TBL] WHERE [Index] = %s";
			$Item = $SQL->Exec(1, $Query, $result['dwItemId']) ? $SQL->GetResult2() : false;
			if ($Item)
			{
				if ($_GET['presentflag'] == 1)
				{
					$Query = "SELECT [m_idPlayer], [MultiServer] FROM [CHARACTER_01_DBF].[dbo].[CHARACTER_TBL] WHERE [account] = %s AND [m_idPlayer] = %s AND [isblock] = 'F'";
					$Character = $SQL->Exec(1, $Query, $_SESSION['user_id'], sprintf("%07d", $_SESSION['m_idPlayer'])) ? $SQL->GetResult2() : false;
					if ($Character)
					{
						if ($Character['MultiServer'] == 0)
						{
							$Query = "USE [CHARACTER_01_DBF] EXEC [dbo].[uspProvideItemToCharacter] @pPlayerID = %s, @pserverindex = '01', @pItemIndex = %s, @pItemCnt = %s";
							$SQL->Exec(0, $Query, $Character['m_idPlayer'], $result['dwItemId'], $result['dwAmount']);
							$Query = "UPDATE [ACCOUNT_DBF].[dbo].[ACCOUNT_TBL] SET [cash] = ( [cash] - %s ) WHERE [account] = %s";
							$SQL->Exec(0, $Query, $result['dwCost'], $_SESSION['user_id']);
						}
						else
						{
							if ($DPSrvr->CreateItem($Character['m_idPlayer'], $result['dwItemId'], $result['dwAmount']))
							{
								$Query = "UPDATE [ACCOUNT_DBF].[dbo].[ACCOUNT_TBL] SET [cash] = ( [cash] - %s ) WHERE [account] = %s";
								$SQL->Exec(0, $Query, $result['dwCost'], $_SESSION['user_id']);
							}
						}
						$Query = "UPDATE [HOMEPAGE_DBF].[dbo].[DONATE_SHOP_TBL] SET [dwPurchase] = ( [dwPurchase] + 1 ) WHERE [SEQ] = %s";
						$SQL->Exec(0, $Query, $result['SEQ']);
						$Query = "INSERT INTO [HOMEPAGE_DBF].[dbo].[DONATE_SHOP_LOG_TBL] ( [m_idPlayerFrom], [m_idPlayerTo], [dwGift], [dwItemId], [dwCost], [dwAmount], [DateTime] ) VALUES ( %s, %s, 0, %s, %s, %s, GETDATE() )";
						$SQL->Exec(0, $Query, $Character['m_idPlayer'], '0000000', $result['dwItemId'], $result['dwCost'], $result['dwAmount']);
						$return = 1;
					}
				}
				else if ($_GET['presentflag'] == 2)
				{
					$Query = "SELECT [account], [m_idPlayer], [MultiServer] FROM [CHARACTER_01_DBF].[dbo].[CHARACTER_TBL] WHERE [m_idPlayer] = %s AND [isblock] = 'F'";
					$Character = $SQL->Exec(1, $Query, sprintf("%07d", $_GET['f_character'])) ? $SQL->GetResult2() : false;
					if ($Character)
					{
						if ($Character['MultiServer'] == 0)
						{
							$Query = "USE [CHARACTER_01_DBF] EXEC [dbo].[uspProvideItemToCharacter] @pPlayerID = %s, @pserverindex = '01', @pItemIndex = %s, @pItemCnt = %s";
							$SQL->Exec(0, $Query, $Character['m_idPlayer'], $result['dwItemId'], $result['dwAmount']);
							$Query = "UPDATE [ACCOUNT_DBF].[dbo].[ACCOUNT_TBL] SET [cash] = ( [cash] - %s ) WHERE [account] = %s";
							$SQL->Exec(0, $Query, $result['dwCost'], $_SESSION['user_id']);
						}
						else
						{
							if ($DPSrvr->CreateItem($Character['m_idPlayer'], $result['dwItemId'], $result['dwAmount']))
							{
								$Query = "UPDATE [ACCOUNT_DBF].[dbo].[ACCOUNT_TBL] SET [cash] = ( [cash] - %s ) WHERE [account] = %s";
								$SQL->Exec(0, $Query, $result['dwCost'], $_SESSION['user_id']);
							}
						}
						$Query = "UPDATE [HOMEPAGE_DBF].[dbo].[DONATE_SHOP_TBL] SET [dwPurchase] = ( [dwPurchase] + 1 ) WHERE [SEQ] = %s";
						$SQL->Exec(0, $Query, $result['SEQ']);
						$Query = "INSERT INTO [HOMEPAGE_DBF].[dbo].[DONATE_SHOP_LOG_TBL] ( [m_idPlayerFrom], [m_idPlayerTo], [dwGift], [dwItemId], [dwCost], [dwAmount], [DateTime] ) VALUES ( %s, %s, 1, %s, %s, %s, GETDATE() )";
						$SQL->Exec(0, $Query, sprintf("%07d", $_SESSION['m_idPlayer']), $Character['m_idPlayer'], $result['dwItemId'], $result['dwCost'], $result['dwAmount']);
						$return = 1;
					}
				}
			}
		}
	}
	echo $return;
?>