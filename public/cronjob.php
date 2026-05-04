 <?php
// $path = '/home/jasa6779/jastip/public/img/fotos/';
// if ($handle = opendir($path)) {

//     while (false !== ($file = readdir($handle))) { 
//         $filelastmodified = filemtime($path . $file);
//         //24 hours in a day * 3600 seconds per hour
//         if((time() - $filelastmodified) > 150*24*3600)
//         {
//           unlink($path . $file);
//         }

//     }

//     closedir($handle); 
// }
?>
<?php
$path = '/home/jasa6779/jastip/public/img/fotos/';
if ($handle = opendir($path)) {
    // 5 days in seconds
    $olderThanSeconds = 5 * 24 * 3600;

    while (false !== ($file = readdir($handle))) { 
        $filePath = $path . $file;
        
        // Check if $file is a regular file and not . or ..
        if (is_file($filePath) && $file != '.' && $file != '..') {
            $filelastmodified = filemtime($filePath);
            if ((time() - $filelastmodified) > $olderThanSeconds) {
                unlink($filePath);
            }
        }
    }

    closedir($handle); 
}
?>
