<?php
require_once 'config.php';

class Database {
    private $pdo;
    
    public function __construct() {
        try {
            $this->pdo = new PDO('sqlite:' . DB_PATH);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage() . " SQL: " . $sql);
            throw $e;
        }
    }
    
    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function fetchOne($sql, $params = []) {
        $result = $this->query($sql, $params)->fetch();
        return $result;
    }
    
    public function insert($table, $data) {
        try {
            $columns = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            
            $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($data);
            
            if ($result) {
                return $this->pdo->lastInsertId();
            } else {
                $error = $stmt->errorInfo();
                throw new Exception("Insert failed: " . $error[2]);
            }
        } catch (PDOException $e) {
            error_log("PDO Exception in insert: " . $e->getMessage());
            throw $e;
        }
    }
    
    // ИСПРАВЛЕННЫЙ МЕТОД UPDATE
    public function update($table, $data, $where, $whereParams = []) {
        try {
            // Проверяем, что данные не пустые
            if (empty($data)) {
                throw new Exception("Нет данных для обновления");
            }
            
            // Формируем SET часть запроса с уникальными именами параметров
            $setParts = [];
            $params = [];
            
            foreach ($data as $column => $value) {
                $paramName = ":set_$column";
                $setParts[] = "$column = $paramName";
                $params[$paramName] = $value;
            }
            $setStr = implode(', ', $setParts);
            
            // Формируем полный SQL запрос
            $sql = "UPDATE $table SET $setStr WHERE $where";
            
            // Добавляем параметры для WHERE
            foreach ($whereParams as $key => $value) {
                // Если ключ строковый (именованный параметр)
                if (is_string($key)) {
                    // Убеждаемся, что ключ начинается с :
                    $paramName = ($key[0] === ':') ? $key : ":$key";
                    $params[$paramName] = $value;
                } else {
                    // Если числовой ключ (неименованный параметр - ?)
                    // Создаем уникальное имя для параметра
                    $paramName = ":where_param_$key";
                    // Заменяем ? в WHERE на именованный параметр
                    $sql = preg_replace('/\?/', $paramName, $sql, 1);
                    $params[$paramName] = $value;
                }
            }
            
            // Логируем для отладки
            error_log("SQL Update: " . $sql);
            error_log("Params: " . print_r($params, true));
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($params);
            
            if ($result) {
                $rowCount = $stmt->rowCount();
                error_log("Update affected rows: " . $rowCount);
                return $rowCount;
            } else {
                $error = $stmt->errorInfo();
                error_log("Update failed: " . print_r($error, true));
                return false;
            }
            
        } catch (PDOException $e) {
            error_log("PDO Exception in update: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function delete($table, $where, $params = []) {
        try {
            $sql = "DELETE FROM $table WHERE $where";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("PDO Exception in delete: " . $e->getMessage());
            throw $e;
        }
    }
}

// Глобальный объект БД
$db = new Database();
?>