<?php
class My_model extends CI_Model {
	
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    
	var $_upload_dir = 'assets/upload/';
	var $_key = 'ID';
	var $_picture=NULL;
	var $_file_name = NULL;
    
    function set_upload($value)
    {
    	$this->_upload_dir = $value;
    }
	function set_table($table_name)
	{
		$this->_tablename = $table_name;
	}
	
	function set_key($key)
	{
		$this->_key = $key;
	}
	
	function set_priority($value){
		$this->_priority = $value;
	}
	
	function set_picture($value)
	{
		$this->_picture = $value;
	}
	
	function set_file($value)
	{
		$this->_file_name = $value;
	}
	
	function get_field_pic()
	{
		return isset($this->_picture)?$this->_picture:FALSE;
	}
	
	function get_table(){
		return ($this->_tablename)?$this->_tablename:'configs';
	}
	
	function get_key(){
		return ($this->_key)?$this->_key:'ID';
	}
	
	function get_priority(){
		return isset($this->_priority)?$this->_priority:'PRIORITY';
	}
	
	function getdetail( $id=NULL , $condition = null)
	{	
		if(is_array($condition)){
			foreach($condition as $key=>$value)
				$this->db->where($key, $value);				
			$query = $this->db->get( $this->get_table());				
		}else{
			if( $this->check($id)){
				$query = $this->db->get_where( $this->get_table(), array( $this->get_key()=>$id));
			}else{
				return false;
			}	
		}	
		
        if( $query && $query->num_rows() > 0 )
            return $query->row();
        else
            return false;
    }
	
	function list_fields()
	{
		return $this->db->list_fields( $this->get_table() );
	}
	
  /**        
    * @return all part of menu
    */
	
	
	function getall( $search = null, $condition=null , $where=null, $offset=0, $limit=NULL, $list_field=NULL, $return_array=FALSE, $field_group_in=NULL, $group_in=NULL, $order_by=NULL, $type='asc', $out_group=FALSE )
	{
		if($search){
			$tmp = NULL;
			$list_fields = $this->list_fields();
			foreach($list_fields as $k)
				$tmp .= $k." LIKE '%".$search."%' OR ";			
			$tmp = '( '.substr($tmp,0,-3).' )';
			unset($list_fields);
			$this->db->where($tmp);
			
		}	

		if(is_array($condition) && count($condition)>0){
			foreach($condition as $key=>$value)
				$this->db->where($key, $value);							
		}
		
		if($where){
		  $this->db->where( $where );
		}
		
		if(is_array($group_in) && !empty($field_group_in) && count($group_in)>0)
		{
			if($out_group){
				$this->db->where_not_in($field_group_in, $group_in);
			}else
				$this->db->where_in($field_group_in, $group_in);
				
		}	
		
		if(!empty($order_by))
		{
			$this->db->order_by( $order_by, $type );
		}
		else
		{
			if( isset($this->_priority) && !empty($this->_priority) ){			
				$this->db->order_by( $this->get_priority(), 'asc' );
			}else{
				$this->db->order_by( $this->get_key(), 'desc' );
			}
		}	
			
		
		if( $limit ){
			$this->db->limit($limit,$offset);
		}
		
		if(is_array($list_field) && count($list_field)>0)
		{
			foreach($list_field as $field)
				$this->db->select($field);
		}
		
		$query = $this->db->get( $this->get_table() );

        if( $query && $query->num_rows() > 0 )
        {
        	if($return_array)
        		return $query->result_array();
			else
			{
				if(isset($limit) && $limit==1)
					return $query->row();
				else	
					return $query->result();
			}		        	
        		
        }else
            return FALSE;
	}
		
	/**
		Delete 1 part
	*/
	
    function delete($id, $condition=NULL)
    {
		if($condition && is_array($condition) && count($condition)>0)
		{
			foreach($condition as $key=>$value)
					$this->db->where($key, $value);	
			$this->db->select($this->get_key());
			$list_delete = $this->db->get($this->get_table());	
			if($list_delete->num_rows()>0)
				foreach($list_delete->result() as $row)
					$this->delete_step2($row->{$this->get_key()});			
		}
		else
		{
			$this->delete_step2($id);
		}
				
		return true;
    }
    
    function delete_step2($id)
    {
    	if(!$this->check($id)) return false;
			
		$this->delete_pic($id);
		
		$this->db->where( $this->get_key(), $id);
		
		$this->db->delete( $this->get_table() );
    }
    
	function delete_pic($id)
	{		
		$image = $this->get_field_pic();
		
		if( $id && $image )
		{
			$detail = $this->getdetail($id);
			if($detail)
			{
				$this->_upload_dir.$detail->$image;			
				@unlink( $this->_upload_dir.'images/'.$detail->$image);
				@unlink( $this->_upload_dir.'thumbs/'.$detail->$image);
			}
			return TRUE;
		}else
		{
			return FALSE;
		}
	}
	
	/**
		update 1 part
	*/
	
	function update( $id, $list_value, $list_id=NULL)
	{   
		if(!$this->check($id) && !$list_id) return false;
		
		$image = $this->get_field_pic();
		if($image && isset($list_value[$image]))		
			$this->delete_pic($id);		
			
		if(!is_array($list_value)) return false;
		
		if($list_id)
			$this->db->where_in( $this->get_key(), $list_id);
		else	
			$this->db->where( $this->get_key(), $id);
        $this->db->update($this->get_table(), $list_value);		
		return true;
    }	
	
	function query($sql=NULL)
	{
		return $this->db->query($sql);
	}
	
	function get_max($field)
	{
		$this->db->select_max($field);
		$max = $this->db->get($this->get_table());
		if($max->num_rows()>0)
		{
			$max = $max->row()->$field;
		}else
		{
			$max = 1;
		}
		
		return $max;
	}
	
	function get_min($field)
	{
		$this->db->select_min($field);
		$min = $this->db->get($this->get_table());
		if($min->num_rows()>0)
		{
			$min = $min->row()->$field;
		}else
		{
			$min = 1;
		}
		
		return $min;
	}
	
	function count_all(){
		return $this->db->count_all( $this->get_table() );
	}
	
	function count_all_where($condition, $search=NULL, $field_group=NULL, $group_in=NULL)
	{
		if(is_array($condition)){
			foreach($condition as $key=>$value)
				$this->db->where($key, $value);							
		}
		
		if($field_group && $group_in)
		{
			$this->db->where_in($field_group, $group_in);
		}
		
		if($search){
			$tmp = NULL;
			$list_fields = $this->list_fields();
			foreach($list_fields as $k)
				$tmp .= $k." LIKE '%".$search."%' OR ";			
			$tmp = '( '.substr($tmp,0,-3).' )';
			unset($list_fields);
			$this->db->where($tmp);	
		}	
		
		return $this->db->count_all_results( $this->get_table() );
	}
	
	/**
		Check 1 part
	*/
	
	function check($id)
	{				
		$this->db->where( $this->get_key(), $id );
		$number = $this->db->count_all_results( $this->get_table() );		
		return $number>0;
	}
	
	/**
		Insert 1 part
	*/
	
	function insert( $list_value=array())
	{			
		$this->db->insert( $this->get_table(), $list_value );
		//echo $this->db->last_query();exit;
		return $this->db->insert_id();		
	}
	
}
?>