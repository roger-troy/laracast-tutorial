<?php

namespace App\Http\Requests;

use App\Models\Submission;
use App\Rules\CheckFileIfRequired;
use App\Rules\CheckPipolInfo;
use App\Rules\CheckQuestionId;
use App\Rules\CheckSubmissionAttachmentRemarksId;
use App\Rules\CompareDefault;
use App\Rules\QuestionCount;
use App\Rules\UniqueArrayValues;
use App\Rules\ValidAmount;
use App\Rules\MaxWords;
use App\Services\TokenService;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class SubmissionRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    return auth()->user()->can('create', Submission::class);
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    $can_update_focal = false;
    if (auth()->user()->can('getAllProjects', Submission::class)) {
      $can_update_focal = true;
    }
    $pipol = null;
    if ($this->input('pipol_code') != null && $this->input('pipol_code') != '') {
      $agency_id = auth()->user()->agency_id;
      if ($can_update_focal) {
        $agency_id = 0;
      }
      $cachedData = Cache::get('pipol_access_token');
      if ($cachedData) {
        $tokenExpiry = $cachedData['expires_at'];
        if (now()->greaterThanOrEqualTo($tokenExpiry)) {
          $accessToken = (new TokenService())->generatePipolAccessToken();
        } else {
          $accessToken = $cachedData['access_token'];
        }
      } else {
        $accessToken = (new TokenService())->generatePipolAccessToken();
      }

      $response = Http::withHeaders(['Accept' => 'application/json'])->withToken($accessToken)->get(config('app.pipol.url') . '/api/project/' . $agency_id . '/' . $this->input('pipol_code'));
      if ($response->successful()) {
        $pipol = collect($response->json());
      }
    }
    $rules = [
      'save_type' => ['required', 'in:save,submit'],
      'pipol_code' => ['required', 'string', new CheckPipolInfo($pipol, null, 'pip_code_vs_arnipap_code')],
      'pipol_title' => ['required', 'string', new CheckPipolInfo($pipol, 'title', 'column')],
      'pipol_chapter_id' => ['required', 'integer', new CheckPipolInfo($pipol, 'mainpdp', 'column')],
      // 'pipol_implementation_readiness' => ['required', 'string', 'in:Proposed,Ongoing', new CheckPipolInfo($pipol, 'SS_implementationreadiness', 'column')],
      'pipol_implementation_readiness' => ['required', 'string', 'in:Proposed,Ongoing'],
      'pipol_funding_source' => ['required', 'integer', 'exists:funding_sources,id', new CheckPipolInfo($pipol, 'mainfsource', 'column')],
      'needs_update' => ['required', 'in:Y,N'],
      'pipol_fundings' => ['nullable', 'array', 'min:1', 'exists:funding_institutions,id'],
      'pipol_fundings.*' => ['required', 'exists:funding_institutions,id'],
      'pipol_budget' => ['nullable', new ValidAmount(1)],
      'pipol_regions' => ['nullable', 'array', 'min:1'],
      'pipol_regions.*' => ['required', 'exists:regions,id'],
      'pipol_spatial' => ['required', 'in:1,2,3,4'],
      'pipol_description' => ['required', 'string', 'min:10', new MaxWords(250)],
      'form_types' => ['required_if:save_type,submit', 'nullable', 'array'],
      'form_types.*' => ['required_if:save_type,submit', Rule::exists('form_types', 'id')->where(function (Builder $query) {
        // if ($this->input('pipol_implementation_readiness') == null || $this->input('pipol_implementation_readiness') == '') {
        //   return $query;
        // } else if ($this->input('pipol_implementation_readiness') == 'Proposed') {
        //   return $query->where('type', 'New');
        // } else {
        //   return $query->where('type', 'Ongoing');
        // }
        return $query;
      })],


      'original_budget' => [Rule::requiredIf(function () {
        return in_array('3', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('3', (array) $this->input('form_types', [])), new ValidAmount(1))],
      'proposed_budget' => [Rule::requiredIf(function () {
        return in_array('3', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('3', (array) $this->input('form_types', [])), [new ValidAmount(1), 'different:original_budget'])],

      'original_implementation_period_start' => [Rule::requiredIf(function () {
        return in_array('4', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('4', (array) $this->input('form_types', [])), 'date')],
      'original_implementation_period_end' => [Rule::requiredIf(function () {
        return in_array('4', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('4', (array) $this->input('form_types', [])), ['date', 'after:original_implementation_period_start'])],
      'proposed_implementation_period_start' => [Rule::requiredIf(function () {
        return in_array('4', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('4', (array) $this->input('form_types', [])), 'date')],
      'proposed_implementation_period_end' => [Rule::requiredIf(function () {
        return in_array('4', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('4', (array) $this->input('form_types', [])), ['date', 'after:proposed_implementation_period_start'])],


      'original_funding_source' => [Rule::requiredIf(function () {
        return in_array('5', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('5', (array) $this->input('form_types', [])), ['integer', 'exists:funding_sources,id'])],
      'original_funding_source_others' => [Rule::requiredIf(function () {
        return in_array('5', (array) $this->input('form_types', [])) && $this->input('original_funding_source') == 6 && $this->input('save_type') == 'submit';
      }), 'nullable', 'string', 'min:2', 'max:255'],
      'proposed_funding_source' => [Rule::requiredIf(function () {
        return in_array('5', (array) $this->input('form_types', [])) && $this->input('save_type') == 'submit';
      }), 'nullable', Rule::when(in_array('5', (array) $this->input('form_types', [])), ['integer', 'exists:funding_sources,id', 'different:original_funding_source'])],
      'proposed_funding_source_others' => [Rule::requiredIf(function () {
        return in_array('5', (array) $this->input('form_types', [])) && $this->input('proposed_funding_source') == 6 && $this->input('save_type') == 'submit';
      }), 'nullable', 'string', 'min:2', 'max:255'],

      'agency_id' => ['required', 'exists:agencies,id', new CompareDefault(auth()->user()->agency_id, $can_update_focal), new CheckPipolInfo($pipol, 'agency_id', 'column')],
      'remarks' => ['nullable', 'string', 'max:3000'],
      'director_name' => ['required_if:save_type,submit', 'nullable', 'string', 'min:2', 'max:255'],
      'director_email' => ['required_if:save_type,submit', 'nullable', 'email:rfc,dns', 'not_regex:/\s/', 'min:2', 'max:255'],
      'director_number' => ['required_if:save_type,submit', 'nullable', 'string', 'min:11', 'max:35'],
      // 'focal_name' => ['required_if:save_type,submit', 'nullable', 'string', 'min:2', 'max:255', new CompareDefault(auth()->user()->full_name, $can_update_focal)],
      // 'focal_email' => ['required_if:save_type,submit', 'nullable', 'email:rfc,dns', 'not_regex:/\s/', 'min:2', 'max:255', new CompareDefault(auth()->user()->email, $can_update_focal)],
      // 'focal_number' => ['required_if:save_type,submit', 'nullable', 'string', 'min:11', 'max:35', new CompareDefault(auth()->user()->phone, $can_update_focal)],
      'focal_name' => ['required_if:save_type,submit', 'nullable', 'string', 'min:2', 'max:255'],
      'focal_email' => ['required_if:save_type,submit', 'nullable', 'email:rfc,dns', 'not_regex:/\s/', 'min:2', 'max:255'],
      'focal_number' => ['required_if:save_type,submit', 'nullable', 'string', 'min:11', 'max:35'],
      'questions' => ['required_if:save_type,submit', 'nullable', 'array', new QuestionCount($this->input('form_types'))],
      'questions.*.id' => ['nullable', 'integer', Rule::exists('submission_attachments', 'id')->where(function (Builder $query) {
        return $query->where('submission_id', $this->route()->submission->id);
      })],
      'questions.*.form_type_id' => ['required_if:save_type,submit', 'nullable', 'integer', Rule::exists('form_types', 'id')->where(function (Builder $query) {
        return $query->whereIn('id', $this->input('form_types'));
      })],
      'questions.*.question_id' => ['required_if:save_type,submit', 'nullable', 'integer', new CheckQuestionId, new UniqueArrayValues($this->input('questions'), 'question_id')],
      'questions.*.file' => [new CheckFileIfRequired($this->input('save_type'), optional($this->route()->submission)->id ?? null), 'nullable', 'file', 'mimes:pdf,jpeg,jpg,png,doc,docx', 'max:10240'],
      'questions.*.remarks' => ['nullable', 'array'],
      'questions.*.remarks.*.remarks' => ['required_if:save_type,submit', 'string', 'min:2', 'max:3000'],
    ];

    foreach ((array) ($this->input('questions') ?? []) as $key => $request_question) {
      foreach ((array) ($request_question['remarks'] ?? []) as $key2 => $request_question_remarks) {
        $rules['questions.' . $key . '.remarks.' . $key2 . '.id'] = ['nullable', 'integer', new CheckSubmissionAttachmentRemarksId($request_question['id'])];
      }
    }

    return $rules;
  }
}
