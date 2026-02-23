<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $email
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $owner_id
 * @property string|null $city
 * @property string|null $state
 * @property string|null $country
 * @property string|null $organization_name
 * @property string|null $industry
 * @property string|null $notes
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CustomerActivity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CustomerAttachment> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\User|null $owner
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CustomerTask> $tasks
 * @property-read int|null $tasks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereOrganizationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereUpdatedAt($value)
 */
	class Customer extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $customer_id
 * @property int $user_id
 * @property string $type
 * @property string|null $subject
 * @property string|null $description
 * @property \Illuminate\Support\Carbon $activity_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read string $color
 * @property-read string $icon
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereActivityDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerActivity whereUserId($value)
 */
	class CustomerActivity extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $customer_id
 * @property int $user_id
 * @property string $file_name
 * @property string $file_path
 * @property string|null $file_type
 * @property int|null $file_size
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read string $formatted_size
 * @property-read string $icon
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereFileSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereFileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerAttachment whereUserId($value)
 */
	class CustomerAttachment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $customer_id
 * @property int $assigned_to
 * @property int $created_by
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property string $priority
 * @property \Illuminate\Support\Carbon|null $due_date
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $assignedTo
 * @property-read \App\Models\User $createdBy
 * @property-read \App\Models\Customer $customer
 * @property-read string $priority_color
 * @property-read string $status_color
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereAssignedTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerTask whereUpdatedAt($value)
 */
	class CustomerTask extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $salutation
 * @property string $first_name
 * @property string $last_name
 * @property string|null $gender
 * @property string|null $job_title
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $city
 * @property string|null $state
 * @property string|null $postal_code
 * @property string|null $country
 * @property string|null $organization_name
 * @property int|null $no_of_employees
 * @property string|null $market_segment
 * @property string|null $industry
 * @property string|null $territory
 * @property string|null $lead_type
 * @property string|null $request_type
 * @property string|null $source
 * @property string $status
 * @property string $priority
 * @property int|null $owner_id
 * @property string|null $notes
 * @property int|null $lead_score
 * @property string|null $follow_up_date
 * @property string|null $tags
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LeadActivity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LeadAttachment> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\User|null $owner
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LeadTask> $tasks
 * @property-read int|null $tasks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereFollowUpDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereJobTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereLeadScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereLeadType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereMarketSegment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereNoOfEmployees($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereOrganizationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereRequestType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereSalutation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereTerritory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Lead whereUpdatedAt($value)
 */
	class Lead extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $lead_id
 * @property int $user_id
 * @property string $type
 * @property string|null $subject
 * @property string|null $description
 * @property \Illuminate\Support\Carbon $activity_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $color
 * @property-read string $icon
 * @property-read \App\Models\Lead $lead
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereActivityDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereLeadId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadActivity whereUserId($value)
 */
	class LeadActivity extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $lead_id
 * @property int $user_id
 * @property string $file_name
 * @property string $file_path
 * @property string|null $file_type
 * @property int|null $file_size
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $download_url
 * @property-read string $formatted_size
 * @property-read string $icon
 * @property-read \App\Models\Lead $lead
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereFileSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereFileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereLeadId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadAttachment whereUserId($value)
 */
	class LeadAttachment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $lead_id
 * @property int $assigned_to
 * @property int $created_by
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property string $priority
 * @property \Illuminate\Support\Carbon|null $due_date
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $assignedTo
 * @property-read \App\Models\User $createdBy
 * @property-read string $priority_color
 * @property-read string $status_color
 * @property-read \App\Models\Lead $lead
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereAssignedTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereLeadId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeadTask whereUpdatedAt($value)
 */
	class LeadTask extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $role
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Customer> $customers
 * @property-read int|null $customers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lead> $leads
 * @property-read int|null $leads_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 */
	class User extends \Eloquent {}
}

