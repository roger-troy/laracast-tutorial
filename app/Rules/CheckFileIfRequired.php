<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class CheckFileIfRequired implements ValidationRule
{
  /**
   * Indicates whether the rule should be implicit.
   *
   * @var bool
   */
  public $implicit = true;
  private $save_type = null;
  private $submission_id = 0;
  private $check_for_revision = false;

  public function __construct($save_type, $submission_id = 0, $check_for_revision = false)
  {
    $this->save_type = $save_type;
    $this->submission_id = $submission_id;
    $this->check_for_revision = $check_for_revision;
  }

  /**
   * Run the validation rule.
   *
   * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
   */
  public function validate(string $attribute, mixed $value, Closure $fail): void
  {
    preg_match('/questions\.(\d+)\.file/', $attribute, $matches);
    $index = $matches[1] ?? null;
    $form_type_id = request()->input('questions.' . $index . '.form_type_id');
    $question_id = request()->input('questions.' . $index . '.question_id');

    $exists = DB::table('form_type_questions')
      ->where('form_type_id', $form_type_id)
      ->where('question_id', $question_id)
      ->where('is_required', 1)
      ->exists();

    $exists2 = DB::table('submission_attachments')
      ->where('form_type_id', $form_type_id)
      ->where('question_id', $question_id)
      ->where('submission_id', $this->submission_id)
      ->whereNotNull('hashed_filename')
      ->exists();

    if ($exists && ($value == null && $exists2 == false) && $this->save_type == 'submit') {
      // $fail('The :attribute is required.');
      $fail('Attachment is required.');
    }

    if ($this->check_for_revision) {
      $exists3 = DB::table('submission_attachments')
        ->where('form_type_id', $form_type_id)
        ->where('question_id', $question_id)
        ->where('submission_id', $this->submission_id)
        ->whereIn('status', [2, 5])
        ->exists();
      if ($this->save_type == 'submit' && $value == null && $exists3) {
        // $fail('The :attribute must be replaced.');
        $fail('The attached file must be replaced.');
      }
    }
  }
}
