<?php
/**
 * Bộ kiểm tra dữ liệu phía backend. Mỗi trường chỉ giữ lỗi đầu tiên.
 */
class Validator {
    private $data;
    private $errors = [];

    public function __construct(array $data) {
        $this->data = $data;
    }

    public function value($field) {
        $v = $this->data[$field] ?? '';
        return is_string($v) ? trim($v) : $v;
    }

    private function fail($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    private function blank($field) {
        $v = $this->value($field);
        return $v === '' || $v === null || $v === [];
    }

    public function required($field, $label) {
        return $this->blank($field) ? $this->fail($field, "$label không được để trống.") : $this;
    }

    public function max($field, $length, $label) {
        if (!$this->blank($field) && mb_strlen($this->value($field)) > $length) {
            $this->fail($field, "$label không được vượt quá $length ký tự.");
        }
        return $this;
    }

    public function min($field, $length, $label) {
        if (!$this->blank($field) && mb_strlen($this->value($field)) < $length) {
            $this->fail($field, "$label phải có ít nhất $length ký tự.");
        }
        return $this;
    }

    public function email($field, $label = 'Email') {
        if (!$this->blank($field) && !filter_var($this->value($field), FILTER_VALIDATE_EMAIL)) {
            $this->fail($field, "$label không đúng định dạng (VD: ten@gmail.com).");
        }
        return $this;
    }

    /** Số điện thoại Việt Nam: 10 số, bắt đầu bằng 0 (di động hoặc cố định) */
    public function phone($field, $label = 'Số điện thoại') {
        if (!$this->blank($field) && !preg_match('/^0\d{9,10}$/', preg_replace('/[\s.\-]/', '', $this->value($field)))) {
            $this->fail($field, "$label không hợp lệ (10–11 chữ số, bắt đầu bằng 0).");
        }
        return $this;
    }

    public function integer($field, $label, $min = null, $max = null) {
        if ($this->blank($field)) {
            return $this;
        }
        $v = $this->value($field);
        if (!preg_match('/^-?\d+$/', (string)$v)) {
            return $this->fail($field, "$label phải là số nguyên.");
        }
        if ($min !== null && (int)$v < $min) {
            return $this->fail($field, "$label phải lớn hơn hoặc bằng $min.");
        }
        if ($max !== null && (int)$v > $max) {
            return $this->fail($field, "$label không được lớn hơn $max.");
        }
        return $this;
    }

    public function positiveMoney($field, $label = 'Giá tiền') {
        if ($this->blank($field)) {
            return $this;
        }
        $v = str_replace(['.', ',', ' '], '', (string)$this->value($field));
        if (!preg_match('/^\d+$/', $v) || (int)$v <= 0) {
            return $this->fail($field, "$label phải là số dương.");
        }
        if ((int)$v > 100000000) {
            return $this->fail($field, "$label quá lớn.");
        }
        return $this;
    }

    public function date($field, $label) {
        if ($this->blank($field)) {
            return $this;
        }
        $d = DateTime::createFromFormat('Y-m-d', $this->value($field));
        if (!$d || $d->format('Y-m-d') !== $this->value($field)) {
            $this->fail($field, "$label không hợp lệ.");
        }
        return $this;
    }

    public function time($field, $label) {
        if (!$this->blank($field) && !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $this->value($field))) {
            $this->fail($field, "$label không hợp lệ (định dạng HH:MM).");
        }
        return $this;
    }

    public function in($field, array $allowed, $label) {
        if (!$this->blank($field) && !in_array($this->value($field), $allowed, true)) {
            $this->fail($field, "$label không hợp lệ.");
        }
        return $this;
    }

    public function url($field, $label) {
        if (!$this->blank($field) && !filter_var($this->value($field), FILTER_VALIDATE_URL)) {
            $this->fail($field, "$label phải là đường dẫn hợp lệ (bắt đầu bằng http:// hoặc https://).");
        }
        return $this;
    }

    /** Kiểm tra trùng giá trị trong bảng (bỏ qua bản ghi đang sửa) */
    public function unique($field, $table, $column, $label, $ignoreId = null, array $extraWhere = []) {
        if ($this->blank($field)) {
            return $this;
        }
        $sql = "SELECT COUNT(*) FROM `$table` WHERE `$column` = ?";
        $params = [$this->value($field)];
        foreach ($extraWhere as $col => $val) {
            $sql .= " AND `$col` = ?";
            $params[] = $val;
        }
        if ($ignoreId) {
            $sql .= " AND id <> ?";
            $params[] = $ignoreId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if ((int)$stmt->fetchColumn() > 0) {
            $this->fail($field, "$label đã tồn tại trong hệ thống.");
        }
        return $this;
    }

    /** Kiểm tra id tham chiếu tồn tại */
    public function exists($field, $table, $label) {
        if ($this->blank($field)) {
            return $this;
        }
        $stmt = db()->prepare("SELECT COUNT(*) FROM `$table` WHERE id = ?");
        $stmt->execute([$this->value($field)]);
        if ((int)$stmt->fetchColumn() === 0) {
            $this->fail($field, "$label không tồn tại.");
        }
        return $this;
    }

    public function addError($field, $message) {
        return $this->fail($field, $message);
    }

    public function passes() {
        return empty($this->errors);
    }

    public function errors() {
        return $this->errors;
    }
}

