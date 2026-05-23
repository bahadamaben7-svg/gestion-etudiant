<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
   <?php
     define('USER1','root' ); define('PASS1', "");
     define('DSN1', 'mysql:host=localhost;dbname=ecole');
      try{
       $dbh=new PDO(DSN1,USER1,PASS1);
       }
       catch(PDOException $e)
       {
       	print "Erreur!:". $e->getMessage() ."<br/>";
        die();
       }
    ?>	

</body>
</html>
 
