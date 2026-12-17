<?php

namespace App\Helpers;

use PDO;

class Validator
{
  protected array $data;
  protected PDO $pdo;
  protected array $errors = [];

  public function __construct(PDO $pdo, array $data = [])
  {
    $this->data = $data;
    $this->pdo = $pdo;
  }

  public function validate(array $rules): array
  {
    foreach ($rules as $field => $ruleString) {
      $fieldRules = explode('|', $ruleString);

      foreach ($fieldRules as $rule) {
        [$ruleName, $parameter] = array_pad(explode(':', $rule, 2), 2, null);

        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '' && in_array('nullable', $fieldRules, true)) {
          continue 2;
        }

        switch ($ruleName) {
          case 'required':
            if ($value === '') {
              $this->errors[$field] = "{$field} harus diisi.";
            }
            break;

          case 'min':
            if ($value !== '' && mb_strlen($value) < (int) $parameter) {
              $this->errors[$field] = "{$field} minimal {$parameter} karakter.";
            }
            break;

          case 'max':
            if ($value !== '' && mb_strlen($value) > (int) $parameter) {
              $this->errors[$field] = "{$field} maximal {$parameter} karakter.";
            }
            break;

          case 'email':
            if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
              $this->errors[$field] = "{$field} harus berupa email yang valid.";
            }
            break;

          case 'unique':
            [$table, $column, $expectId] = array_pad(explode(',', $parameter), 3, null);

            $sql = "select count(*) from {$table} where {$column} = :value";
            if ($expectId !== null) {
              $sql .= " AND id != :id";
            }

            $stmt = $this->pdo->prepare($sql);
            $params = ['value' => $value];

            if ($expectId !== null) {
              $params['id'] = $expectId;
            }

            $stmt->execute($params);

            if ($stmt->fetchColumn() > 0) {
              $this->errors[$field] = "{$field} sudah digunakan.";
            }
            break;

          case 'same':
            if (
              $value !== '' &&
              $value !== ($this->data[$parameter] ?? '')
            ) {
              $this->errors[$field] = "{$field} tidak sama dengan {$parameter}.";
            }
            break;

          case 'in':
            $allowedValues = explode(',', $parameter);
            if ($value !== '' && !in_array($value, $allowedValues, true)) {
              $this->errors[$field] = "{$field} memiliki nilai yang tidak valid.";
            }
            break;

          case 'image':
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
              if (@getimagesize($_FILES[$field]['tmp_name']) === false) {
                $this->errors[$field] = "{$field} harus berupa gambar yang valid.";
              }
            }
            break;

          case 'mimes':
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
              $extension = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));

              $allowedExtensions = explode(',', $parameter);
              if (!in_array($extension, $allowedExtensions, true)) {
                $this->errors[$field] = "{$field} harus berupa " . implode(', ', $allowedExtensions) . ".";
              }
            }
            break;

          case 'mimetypes':
            if (
              isset($_FILES[$field]) &&
              $_FILES[$field]['error'] === UPLOAD_ERR_OK
            ) {
              $finfo = finfo_open(FILEINFO_MIME_TYPE);
              $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
              finfo_close($finfo);

              $allowedMimes = explode(',', $parameter);

              if (!in_array($mime, $allowedMimes, true)) {
                $this->errors[$field] = "{$field} memiliki tipe file yang tidak valid.";
              }
            }
            break;

          case 'max_size':
            if (
              isset($_FILES[$field]) &&
              $_FILES[$field]['error'] === UPLOAD_ERR_OK
            ) {
              $maxKb = (int) $parameter;

              if ($_FILES[$field]['size'] > ($maxKb * 1024)) {
                $this->errors[$field] = "{$field} maksimal {$maxKb} KB.";
              }
            }
            break;

          case 'letters_numbers':
            if ($value !== '' && !preg_match('/^(?=.*[a-zA-Z])(?=.*[0-9]).+$/', $value)) {
              $this->errors[$field] = "{$field} harus mengandung huruf dan angka.";
            }
            break;

          case 'date':
            if ($value !== '') {
              $date = \DateTime::createFromFormat('Y-m-d', $value);

              if (!$date || $date->format('Y-m-d') !== $value) {
                $this->errors[$field] = "{$field} harus berupa tanggal yang valid.";
              }
            }
            break;

          case 'after':
            $compareDate = $this->data[$parameter] ?? '';

            if ($value !== '' && $compareDate !== '') {
              $date1 = strtotime($value);
              $date2 = strtotime($compareDate);

              if ($date1 === false || $date2 === false || $date1 <= $date2) {
                $this->errors[$field] = "{$field} harus lebih besar dari {$parameter}.";
              }
            }
            break;

          case 'exists':
            [$table, $column] = explode(',', $parameter, 2);

            $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = :value";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['value' => $value]);

            if ($stmt->fetchColumn() == 0) {
              $this->errors[$field] = "{$field} tidak ditemukan.";
            }
            break;

          case 'time':
            if ($value !== '') {
              $time = \DateTime::createFromFormat('H:i', $value);

              if (!$time || $time->format('H:i') !== $value) {
                $this->errors[$field] = "{$field} harus berupa jam yang valid.";
              }
            }
            break;
        }
      }
    }

    return $this->errors;
  }

  public function fails(): bool
  {
    return !empty($this->errors);
  }

  public function errors(): array
  {
    return $this->errors;
  }
}
