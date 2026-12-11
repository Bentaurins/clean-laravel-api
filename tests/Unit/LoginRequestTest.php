<?php

namespace Tests\Unit;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

final class LoginRequestTest extends TestCase
{
    private function validateData(array $data)
    {
        $request = new LoginRequest();

        return Validator::make(
            $data,
            $request->rules(),
            $request->messages()
        );
    }

    public function testRejeitaEmailAusente(): void
    {
        $validator = $this->validateData([
            'password' => '123456',
        ]);

        $this->assertTrue($validator->fails());

        $this->assertSame(
            'MissingParamError: email',
            $validator->errors()->first('email')
        );
    }

    public function testRejeitaEmailInvalido(): void
    {
        $validator = $this->validateData([
            'email' => 'email-invalido',
            'password' => '123456',
        ]);

        $this->assertTrue($validator->fails());

        $this->assertSame(
            'InvalidParamError: email',
            $validator->errors()->first('email')
        );
    }

    public function testRejeitaSenhaAusente(): void
    {
        $validator = $this->validateData([
            'email' => 'teste@exemplo.com',
        ]);

        $this->assertTrue($validator->fails());

        $this->assertSame(
            'MissingParamError: password',
            $validator->errors()->first('password')
        );
    }

    public function testAceitaDadosValidos(): void
    {
        $validator = $this->validateData([
            'email' => 'teste@exemplo.com',
            'password' => '123456',
        ]);

        $this->assertFalse($validator->fails());
    }
}
