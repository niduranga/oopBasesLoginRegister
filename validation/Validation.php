<?php

namespace validation;
class Validation
{
    public function sanitize($conn, $input): string
    {
        return mysqli_real_escape_string($conn, trim($input));
    }
}