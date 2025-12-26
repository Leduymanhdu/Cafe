<?php
include('config.php');
// Hàm lấy tất cả sinh viên
function SelectAll($select)
{    
    global $conn;      
    try {        
        $stmt = $conn->prepare($select);
        $stmt->setFetchMode(PDO::FETCH_ASSOC); // Đặt chế độ fetch trước khi execute
        $stmt->execute();    
        $arr = $stmt->fetchAll(); //Lấy tất cả đưa vào mảng      
        $stmt->closeCursor(); //Close kết nối
    } catch (PDOException $e) {
        echo "</br>Error: " . $e->getMessage();
    }    
    return $arr;
}
function Execute($sql)
{    
    global $conn;     // Gọi tới biến toàn cục $conn   
    $row = 0; // Khởi tạo mặc định
    try
    {   // echo "</br> $sql";
       // $conn->beginTransaction(); //Bắt đầu giao dịch
        $stmt = $conn->prepare($sql);       
        $stmt->execute(); 
        $row = $stmt->rowCount();
      //  $conn->commit(); //Kết thúc giao dịch       
        
      //  echo $stmt->rowCount() . " records INSERT successfully";   
    }
    catch(PDOException $e){
     //   $conn->rollBack(); //Quay lại trạng thái trước khi giao dịch
        echo "</br>Error: " . $e->getMessage();
    }   
    return $row;//Trả về số dòng thực thi
}
function Execute_GetID_Insert($sql)
{    
    global $conn;     // Gọi tới biến toàn cục $conn      
    $last_id = 0; // Khởi tạo mặc định
    try {   
        $stmt = $conn->prepare($sql);       
        $stmt->execute();        
        $last_id = $conn->lastInsertId();      
        //$stmt->closeCursor(); // Có thể thêm nếu cần
    }
    catch(PDOException $e){
        echo "</br>Error: " . $e->getMessage();
    }   
    return $last_id;//Trả về id vừa thêm
}
function save($sql, $para=[]){
    global $conn;
    try{
        $st = $conn->prepare($sql);
        $st->execute($para);
    }catch(PDOException $e){
        echo "</br>Error: " . $e->getMessage();
    }   
}
//Xử lý thêm
//$sql="INSERT INTO THANHVIEN('MA','TEN') VALUES (?,?)";
//$kq=save($sql,[$ma, $ten]);
?>