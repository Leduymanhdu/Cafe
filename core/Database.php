<?php
/**
 * Database Connection Class
 * Xử lý kết nối và tương tác với MySQL
 */

class Database {
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "webbanhang";
    protected $conn;

    public function __construct() {
        $this->conn = mysqli_connect(
            $this->servername,
            $this->username,
            $this->password,
            $this->dbname
        );

        if (!$this->conn) {
            die("Kết nối database thất bại: " . mysqli_connect_error());
        }

        // Set charset để hỗ trợ UTF-8
        mysqli_set_charset($this->conn, "utf8mb4");
    }

    /**
     * Thực thi query với prepared statement
     * Hỗ trợ named parameters (:param_name) hoặc positional (?)
     */
    public function query($sql, $params = []) {
        // Nếu không có params, dùng query thường
        if (empty($params)) {
            return mysqli_query($this->conn, $sql);
        }

        // Convert named parameters to positional
        $processedSql = $sql;
        $values = [];
        $types = '';

        // Tìm tất cả named parameters
        if (preg_match_all('/:(\w+)/', $sql, $matches)) {
            foreach ($matches[1] as $paramName) {
                if (array_key_exists($paramName, $params)) {
                    $value = $params[$paramName];
                    $values[] = $value;
                    
                    // Determine type
                    if (is_null($value)) {
                        $types .= 's'; // NULL được bind như string
                    } elseif (is_int($value)) {
                        $types .= 'i';
                    } elseif (is_float($value)) {
                        $types .= 'd';
                    } else {
                        $types .= 's';
                    }
                } else {
                    trigger_error("Parameter ':$paramName' not found", E_USER_WARNING);
                }
            }

            // Replace named parameters with ?
            $processedSql = preg_replace('/:(\w+)/', '?', $sql);
        }

        // Prepare và execute
        $stmt = mysqli_prepare($this->conn, $processedSql);
        if (!$stmt) {
            trigger_error("Query error: " . mysqli_error($this->conn), E_USER_WARNING);
            return false;
        }

        // Bind parameters nếu có
        if (!empty($values)) {
            array_unshift($values, $types);
            if (!call_user_func_array([$stmt, 'bind_param'], $this->makeRefArray($values))) {
                trigger_error("Bind parameter error: " . $stmt->error, E_USER_WARNING);
                return false;
            }
        }

        // Execute
        if (!mysqli_stmt_execute($stmt)) {
            trigger_error("Execute error: " . $stmt->error, E_USER_WARNING);
            return false;
        }

        // For SELECT-like statements, return a result set; otherwise return true
        $result = mysqli_stmt_get_result($stmt);
        if ($result !== false) {
            return $result;
        }
        return true;
    }

    /**
     * Helper function để convert array to references
     */
    private function makeRefArray(&$arr) {
        $refs = [];
        foreach ($arr as &$val) {
            $refs[] = &$val;
        }
        return $refs;
    }

    /**
     * Lấy một dòng dữ liệu
     */
    public function fetchOne($sql, $params = []) {
        $result = $this->query($sql, $params);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    /**
     * Lấy tất cả dữ liệu
     */
    public function fetchAll($sql, $params = []) {
        $result = $this->query($sql, $params);
        $data = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    /**
     * Insert dữ liệu
     */
    public function insert($sql, $params = []) {
        $result = $this->query($sql, $params);
        if ($result) {
            return $this->lastInsertId();
        }
        return false;
    }

    /**
     * Lấy số dòng
     */
    public function numRows($sql, $params = []) {
        $result = $this->query($sql, $params);
        return mysqli_num_rows($result);
    }

    /**
     * Escape string để tránh SQL injection
     */
    public function escape($string) {
        return mysqli_real_escape_string($this->conn, $string);
    }

    /**
     * Lấy ID vừa insert
     */
    public function lastInsertId() {
        return mysqli_insert_id($this->conn);
    }

    /**
     * Đóng kết nối
     */
    public function close() {
        mysqli_close($this->conn);
    }
}
?>
