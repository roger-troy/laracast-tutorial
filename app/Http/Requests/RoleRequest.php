<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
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
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    return [
      'name' => ['required', 'string', 'min:1', 'max:255', Rule::unique('roles')->ignore($this->route()->role->id ?? null)],
      'description' => ['required', 'string', 'min:1', 'max:1000'],
      'permissions' => ['nullable', 'array', 'exists:permissions,id'],
      'funding_sources' => [Rule::requiredIf(function () {
        return $this->route()->role != null && in_array(29, $this->input('permissions'));
      }), 'nullable', 'array', 'exists:funding_sources,id'],
      'fundings' => [Rule::requiredIf(function () {
        return $this->route()->role != null && in_array(29, $this->input('permissions')) && (in_array(2, $this->input('funding_sources')) || in_array(3, $this->input('funding_sources')));
      }), 'nullable', 'array', 'exists:funding_institutions,id'],
      // 'chapters' => [Rule::requiredIf(function () {
      //   return $this->route()->role != null && in_array(30, $this->input('permissions'));
      // }), 'nullable', 'array', 'exists:chapters,id'],
    ];
  }
}
