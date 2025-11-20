<?php

namespace App\Exceptions;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException as BaseValidationException;

class ValidationException extends BaseValidationException
{
    public function render($request): JsonResponse
    {
        return response()->json([
            'code' => 422,
            'status' => 'error',
            'msg' => '数据验证失败:'.implode(',',$this->formatErrors($this->errors())),
            'data' => (object)[],
        ], 422);
    }

    // 格式化错误信息
    protected function formatErrors(array $errors): array
    {
        $formatted = [];
        foreach ($errors as $field => $messages) {
            $formatted[$field] = implode(' ', $messages);
        }
        return $formatted;
    }
}