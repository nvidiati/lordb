<?php 
    session_start();
    if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: login.php");
        exit;
        }

    $title="Backup | Lordish";

    if(isset($_POST['backupRestore'])) {
        $con = mysqli_connect("localhost","root","","lord_db");
        $backupRestore = $_POST['backupRestore'];

        if ($backupRestore == 'backup'){        
            $data = $_POST['data'];
            
            //Dump the MySQL database
            if ($data == "wd"){
                //With data
                    $tables = array();
                    $query = mysqli_query($con, 'SHOW TABLES');
                    while($row = mysqli_fetch_row($query)){
                         $tables[] = $row[0];
                    }

                    $result = "";
                    foreach($tables as $table){
                    $query = mysqli_query($con, 'SELECT * FROM '.$table);
                    $num_fields = mysqli_num_fields($query);

                    $result .= 'DROP TABLE IF EXISTS '.$table.';';
                    $row2 = mysqli_fetch_row(mysqli_query($con, 'SHOW CREATE TABLE '.$table));
                    $result .= "\n\n".$row2[1].";\n\n";

                    for ($i = 0; $i < $num_fields; $i++) {
                    while($row = mysqli_fetch_row($query)){
                       $result .= 'INSERT INTO '.$table.' VALUES(';
                         for($j=0; $j<$num_fields; $j++){
                           $row[$j] = addslashes($row[$j]);
                           $row[$j] = str_replace("\n","\\n",$row[$j]);
                           if(isset($row[$j])){
                               $result .= '"'.$row[$j].'"' ; 
                            }else{ 
                                $result .= '""';
                            }
                            if($j<($num_fields-1)){ 
                                $result .= ',';
                            }
                        }
                        $result .= ");\n";
                    }
                    }
                    $result .="\n\n";
                    }

                //Create Folder
                $folder = 'Backup_Files/';
                if (!is_dir($folder))
                mkdir($folder, 0777, true);
                chmod($folder, 0777);

                $date = date("Y-m-d-H-i-s"); 
                $filename = $folder."db_backup_".$date; 

                $handle = fopen($filename.'.sql','w+');
                fwrite($handle,$result);
                fclose($handle);

                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename='.basename($filename.'.sql'));
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filename.'.sql'));
                readfile($filename.'.sql');
                exit;
            }
            else{
                //Without data
                echo "
                <script>
                    alert('NOT ACTUALLY WORKING');
                </script>
                ";
            }
        }
        else{//Restore the database

            $target_path = getcwd();
            $databasefilename = $_FILES["databasefile"]["name"];
 
            //Upload the database file to current working directory
            move_uploaded_file($_FILES["databasefile"]["tmp_name"], $target_path . '/' . $databasefilename);
 
            //Restore the database          
        //    exec('mysql -u '. $username .' -p'. $password .' '. $databasename .' < '. $databasefilename);
             
            //Remove the file from server
         //   exec('rm ' . $databasefilename);
        }
        
    }

///////////////////////////////////////////////////////////////////////////////////
    if(isset($_POST['backupRestoreX'])) {
        $username = "root";
        $password = "";
        $databasename = "lord_db";
        $host = "localhost";
        $backupRestore = $_POST['backupRestore'];
 
        if ($backupRestore == 'backup'){        
            $data = $_POST['data'];
            $now = str_replace(":", "", date("Y-m-d H:i:s"));
            $outputfilename = $databasename . '-' . $now . '.db';
            $outputfilename = str_replace(" ", "-", $outputfilename);
 
            //Dump the MySQL database
            if ($data == "wd"){
                //With data
             //   exec('mysqldump -hlocalhost -u'.$username.' -p'.$password.' '.$databasename.' > '.$outputfilename);
                exec('mysqldump –opt -u=' . $username . ' --password=' . $password . ' --host=' . $host . ' ' . $databasename . ' > ' . $outputfilename);
            }
            else{
                //Without data
                exec('mysqldump --no-data  -u'.$username.' -p'.$password.' '.$databasename.' > '.$outputfilename);
            }   
 
            //Download the database file
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename='.basename($outputfilename));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($outputfilename));
            ob_clean();
            flush();
            readfile($outputfilename);
         
            //After download remove the file from server
            exec('rm ' . $outputfilename);  
 
        }
        else{//Restore the database
 
            $target_path = getcwd();
            $databasefilename = $_FILES["databasefile"]["name"];
 
            //Upload the database file to current working directory
            move_uploaded_file($_FILES["databasefile"]["tmp_name"], $target_path . '/' . $databasefilename);
 
            //Restore the database          
            exec('mysql -u '. $username .' -p'. $password .' '. $databasename .' < '. $databasefilename);
             
            //Remove the file from server
            exec('rm ' . $databasefilename);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
     <head>
        <?php include("head.php");?>
        <script charset="utf-8" type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $(".restoreFile").hide();
            });
            function checkParameters(){
                if($("#restore").is(':checked')){
                    var filename = $(".restoreFile").val();
                    if(filename == ""){
                        alert("Please choose a file.");return false;
                    }
                    else{
                        var valid_extensions = /(\.db|\.sql)$/;   
                        if (!valid_extensions.test(filename)){ 
                            alert('Invalid file format.');return false;
                        }                   
                    }
                }
                else{
                    return true;
                }
            }
            function showHide(id){
                if (id == "backup"){
                    $(".backupRadio").show();
                    $(".restoreFile").hide();
                }
                else{
                    $(".backupRadio").hide();
                    $(".restoreFile").show();
                }
            }
        </script>
    </head>
    <body>
    <?php include("navbar.php");    ?>

        <form id="form_backup" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" onsubmit="return checkParameters();" enctype="multipart/form-data">
        <table class="tabla_backup" align="center">
            <tr>
                <td colspan="3" align="center"><h3><b>Backups y Restauraciones</b></h3></td>
            </tr>
            <tr>
                <td colspan="3"><h4>Por favor seleccione la operacion correspondiente para la accion que desea realizar:</h4><br/></td>
            </tr>
            <tr>
                <td colspan="2"><b id="backres">Backup</b> <input type="radio" name="backupRestore" id="backup" value="backup" checked="true" onclick="showHide(this.id);" /></td>
                <td>
                    <div class="backupRadio">
                        <input type="radio" name="data" value="wd" checked="true" />Con los datos &nbsp;&nbsp; 
                        <input type="radio" name="data" value="wod"/>Sin los datos
                    </div>
                </td>
            </tr>
            <tr>
                <td><b id="backres">Restore</b> <input type="radio" name="backupRestore" id="restore" value="restore" onclick="showHide(this.id);" /></td>
                <td></td>
                <td><input class="restoreFile" type="file" name="databasefile" /></td>
            </tr>
            <tr>
                <td class="boton_backup" colspan="3" align="center"><input type="submit" value="EJECUTAR"/></td>
            </tr>
        </table>
        </form>
    </body>   
</html>