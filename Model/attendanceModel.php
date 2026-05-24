<?php

class attendanceModel
{
    function addAttendance($connection, $tablename, $name, $id, $date, $status)
    {
        $sql= "INSERT INTO " .$tablename. "(Employee_Name,Employee_Id,Attendance_Date, Status) VALUES ('".$name."','".$id."','".$date."','".$status."')";
        $result =$connection->query($sql);
        return $result;

    }
    function deleteAttendance($connection, $tablename, $attendanceId)
    {
        $sql = "DELETE FROM " .$tablename. " WHERE Attendance_Id='".$attendanceId."'";
        $result = $connection->query($sql);
        return $result;
    }
    function getAttendance($connection, $tablename)
    {
        $sql = "SELECT * FROM " .$tablename;
        $result = $connection->query($sql);
        $records = array();
        if($result && $result->num_rows > 0)
            {
                while($row = $result->fetch_assoc())
                    {
                        $records[] = $row;
                    }
            }
        return $records;
    
    }
    function checkEmployeeName($connection,$tablename, $id,$name)
    {
        $sql = "SELECT * FROM " .$tablename. " WHERE Employee_Id='".$id."' AND Employee_Name!='".$name."'";
        $result = $connection->query($sql);
        return $result;
    }
       function checkAttendance($connection,$tablename, $id,$date)
       {
            $sql = "SELECT * FROM " . $tablename . " WHERE Employee_Id=? AND Attendance_Date=?";
            $result = $connection->prepare($sql);
            $result->bind_param("ss",$id,$date);
            $result->execute();
            $results=$result->get_result();
            return $results;
       }
}
   
?>