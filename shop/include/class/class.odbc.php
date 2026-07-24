 <?php
	class MSSQL
	{
		public $query = null;
		public $fetch = null;
		protected $fetca;
		protected $mfetc;
		
		public function SetFetchMode($mode)
		{
			switch ($mode)
			{
				case 1: { $this->fetca = true; $this->mfetc = false; break; }
				case 2: { $this->fetca = true; $this->mfetc = true; break; }
				default: { $this->fetca = false; $this->mfetc = false; break; }
			}
		}
		
		public function GetResult($bMulti = false)
		{
			return $bMulti ? $this->fetch : $this->fetch[sizeof($this->fetch) - 1]['retval'];
		}
		
		public function GetResult2($bMulti = false)
		{
			return $bMulti ? $this->fetch : $this->fetch[sizeof($this->fetch) - 1];
		}
		
		public function Escape($arg)
		{
			foreach ($arg as $value)
				is_numeric($value) ? $return[] = $value : $return[] = "0x".bin2hex( $value );
			return $return;
		}

		public function Exec()
		{
			//unset($this->fetch);
			$this->fetch = null;
		
			if( !func_num_args() )
				return false;
				
			$arg = func_get_args();
			
			$this->SetFetchMode($arg[0]);
			unset($arg[0]);
						
			$query = $arg[1];
			unset($arg[1]);
			
			if( count( $arg ) )
				$query = vsprintf( $query, $this->Escape( $arg ) );
			
			$mssql = odbc_connect('Driver={SQL Server Native Client '.MSSQL_VERS.'.0};Server='.MSSQL_HOST.';Port='.MSSQL_PORT.';Database=master;Trusted_Connection='.( MSSQL_TRUS ? 'yes' : 'no' ).';', MSSQL_USER, MSSQL_PASS);
			$this->query = odbc_exec( $mssql, $query );
			
			if( $this->fetca )
			{
				if( $this->mfetc )
					while( $fetch = odbc_fetch_array( $this->query ) )
						$this->fetch[] = $fetch;
				else
					$this->fetch[] = odbc_fetch_array( $this->query );
			}
			
			if( is_resource( $this->query ) )
				odbc_free_result( $this->query );
				
			odbc_close( $mssql );
			return true;
		}
		
		public function m_fetch()
		{
			$return = null;			
			$i = 0;			
			while( isset( $this->fetch[$i] ) )
			{
				$return[] = $this->fetch[$i];
				$i++;
			}
			return $return;
		}
	}
?> 