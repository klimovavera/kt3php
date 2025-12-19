<?php
class Cleaner {
    public function clean($input) {
        if (is_array($input)) {
            foreach ($input as $key => $value) {
                $input[$key] = $this->clean($value);
            }
            return $input;
        }
        
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
}
?>