<?php
    include("dbconfig_robotisp.php");
    date_default_timezone_set('Asia/Dhaka');
    
    if($_SERVER['REQUEST_METHOD']=='POST'){    
     
		$acc_name = $_POST['acc_name'];
        $acc_desc = $_POST['acc_desc'];
        $entry_by = $_POST['entry_by'];
    
        $sql = "INSERT INTO tbl_accounts_head (acc_name, acc_desc, entry_by) 
        VALUES 
        ('$acc_name', '$acc_desc', $entry_by)";
        
        if(mysqli_query($con,$sql)){
            echo "Account Head Added !";
        }else{
            echo "Error Happend !";
        }
    }
		
?>