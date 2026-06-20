<?php
/**
 * Input Validator Class
 * Validates user input
 */

class Validator {
    private $data = [];
    private $errors = [];
    private $rules = [];

    /**
     * Constructor
     */
    public function __construct($data = []) {
        $this->data = $data;
    }

    /**
     * Create validator instance
     */
    public static function make($data) {
        return new self($data);
    }

    /**
     * Add validation rules
     */
    public function rules($rules) {
        $this->rules = $rules;
        return $this;
    }

    /**
     * Validate the data
     */
    public function validate() {
        foreach ($this->rules as $field => $fieldRules) {
            $value = $this->data[$field] ?? null;

            foreach (explode('|', $fieldRules) as $rule) {
                $this->validateRule($field, $value, $rule);
            }
        }

        return empty($this->errors);
    }

    /**
     * Validate a single rule
     */
    private function validateRule($field, $value, $rule) {
        if (strpos($rule, ':') !== false) {
            list($ruleName, $ruleParams) = explode(':', $rule, 2);
        } else {
            $ruleName = $rule;
            $ruleParams = '';
        }

        switch ($ruleName) {
            case 'required':
                if (empty($value)) {
                    $this->addError($field, ucfirst($field) . ' is required');
                }
                break;

            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, ucfirst($field) . ' must be a valid email');
                }
                break;

            case 'min':
                if (!empty($value) && strlen($value) < intval($ruleParams)) {
                    $this->addError($field, ucfirst($field) . ' must be at least ' . $ruleParams . ' characters');
                }
                break;

            case 'max':
                if (!empty($value) && strlen($value) > intval($ruleParams)) {
                    $this->addError($field, ucfirst($field) . ' must not exceed ' . $ruleParams . ' characters');
                }
                break;

            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, ucfirst($field) . ' must be numeric');
                }
                break;

            case 'phone':
                if (!empty($value) && !preg_match('/^[+]?[0-9]{10,}$/', str_replace([' ', '-', '(', ')'], '', $value))) {
                    $this->addError($field, ucfirst($field) . ' must be a valid phone number');
                }
                break;

            case 'url':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->addError($field, ucfirst($field) . ' must be a valid URL');
                }
                break;

            case 'date':
                if (!empty($value) && !strtotime($value)) {
                    $this->addError($field, ucfirst($field) . ' must be a valid date');
                }
                break;

            case 'unique':
                if (!empty($value)) {
                    $this->validateUnique($field, $value, $ruleParams);
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($this->data[$confirmField] ?? null)) {
                    $this->addError($field, ucfirst($field) . ' confirmation does not match');
                }
                break;

            case 'in':
                $allowed = explode(',', $ruleParams);
                if (!empty($value) && !in_array($value, $allowed)) {
                    $this->addError($field, ucfirst($field) . ' must be one of: ' . implode(', ', $allowed));
                }
                break;

            case 'regex':
                if (!empty($value) && !preg_match($ruleParams, $value)) {
                    $this->addError($field, ucfirst($field) . ' format is invalid');
                }
                break;

            case 'file':
                if (isset($_FILES[$field]) && $_FILES[$field]['size'] > MAX_FILE_SIZE) {
                    $this->addError($field, ucfirst($field) . ' is too large');
                }
                break;

            case 'mimes':
                if (isset($_FILES[$field])) {
                    $allowedMimes = explode(',', $ruleParams);
                    if (!in_array($_FILES[$field]['type'], $allowedMimes)) {
                        $this->addError($field, ucfirst($field) . ' format is not allowed');
                    }
                }
                break;
        }
    }

    /**
     * Validate unique field
     */
    private function validateUnique($field, $value, $params) {
        list($table, $column) = explode(',', $params);

        $db = Database::getInstance();
        $result = $db->select($table, [$column => $value])->single();

        if ($result) {
            $this->addError($field, ucfirst($field) . ' is already taken');
        }
    }

    /**
     * Add error message
     */
    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    /**
     * Get errors
     */
    public function errors() {
        return $this->errors;
    }

    /**
     * Get error for field
     */
    public function error($field) {
        return $this->errors[$field] ?? [];
    }

    /**
     * Check if has errors
     */
    public function hasErrors() {
        return !empty($this->errors);
    }

    /**
     * Sanitize data
     */
    public static function sanitize($data) {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitize($value);
            } else {
                $sanitized[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        }

        return $sanitized;
    }

    /**
     * Sanitize single value
     */
    public static function sanitizeValue($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate CSRF token
     */
    public static function validateCsrf($token = null) {
        if ($token === null) {
            $token = $_POST[CSRF_TOKEN_NAME] ?? $_REQUEST[CSRF_TOKEN_NAME] ?? '';
        }

        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            return false;
        }

        return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    /**
     * Generate CSRF token
     */
    public static function generateCsrfToken() {
        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }

        return $_SESSION[CSRF_TOKEN_NAME];
    }
}
