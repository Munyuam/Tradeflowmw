<?php

function pdoQuery(array $sqls) {
    global $dbo;
    $done = 0;

    try {
        $dbo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $dbo->beginTransaction();

        foreach ($sqls as $sql) {
            // Prepare the SQL statement
            $stmt = $dbo->prepare($sql);
            
            // Execute the statement using a secure approach
            $stmt->execute();
            $done += $stmt->rowCount();
        }

        $dbo->commit();
    } catch (Exception $e) {
        $dbo->rollBack();
        $done = "ERROR: " . $e->getMessage() . "\n";
    }

    return $done;
}

//-------------------------
function myResult($sql) {
    global $dbo;
    $info = "";

    try {
        $stmt = $dbo->prepare($sql);
        $stmt->execute();
        $myrow = $stmt->fetch(PDO::FETCH_NUM);

        if ($myrow && !empty(array_filter($myrow))) {
            $info = $myrow[0];
        }
    } catch (Exception $e) {
        $info = "ERROR: " . $e->getMessage();
    }

    return $info;
}

//-------------------------
function pdoSelectCols($sql): array {
    global $dbo;
    $out = [];

    try {
        $stmt = $dbo->prepare($sql);
        $stmt->execute();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $out[] = $row;
        }
    } catch (Exception $e) {
        $out['error'] = "ERROR: " . $e->getMessage();
    }

    return $out;
}


?>
