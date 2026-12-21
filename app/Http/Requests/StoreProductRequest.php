<?php
namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:10'],
            'brand'       => ['required', 'string', 'min:5'],
            'category_id' => ['required', 'exists:categories,id'],
            'price'       => ['required', 'numeric'],
            'weight'      => ['required', 'numeric'],
            'description' => ['required', 'string'],
        ];
    }

    public function attributes()
    {
        return [
            'category_id' => 'Category',
        ];
    }

    // public function passedValidation()
    // {
    //     $this->merge([
    //         'price' => $this->price * 100,
    //     ]);
    // }
}
