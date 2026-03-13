<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
  use HasFactory;

  protected $guarded = [];

  public function creator()
  {
    return $this->belongsTo(User::class, 'created_by');
  }

  public function users()
  {
    return $this->hasMany(User::class);
  }

  public function permissions()
  {
    return $this->belongsToMany(Permission::class);
  }

  public function fundings()
  {
    return $this->belongsToMany(FundingInstitution::class);
  }

  public function chapters()
  {
    return $this->belongsToMany(Chapter::class);
  }

  public function funding_sources()
  {
    return $this->belongsToMany(FundingSource::class);
  }
}
