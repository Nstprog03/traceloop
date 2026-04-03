<?php

namespace App\Http\Livewire;

use App\Models\loggedInUsers;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class loggedInUsersInfoTable extends LivewireTableComponent
{
    protected $model = loggedInUsers::class;
    public bool $showButtonOnHeader = false;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('last_active_time', 'desc')
            ->setQueryStringStatus(false);
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make('User', 'user_id')->format(function($column, $value, $row){
                return !empty($value->getUser) ? $value->getUser->first_name.' '.$value->getUser->last_name : '';
            }),
            Column::make('Last active time', 'last_active_time')->format(function($column, $value, $row){
                return Carbon::parse($column)->format('m/d/Y H:i:s');
            }),
            Column::make('Session length', 'loggedin_time')->format(function($column, $value, $row) {
                $currentTime = Carbon::now();

                // Check if last_active_time exists and is more than 1 hour ago
                // if (!empty($value->last_active_time)) {
                //     $lastActive = Carbon::parse($value->last_active_time);

                //     if ($lastActive->diffInHours($currentTime) > 1) {
                //         // Update the database record to set both fields to NULL
                //         loggedInUsers::where('id', $value->id) // Assuming $row->id is the primary key
                //             ->update([
                //                 'loggedin_time' => null,
                //                 'last_active_time' => null,
                //             ]);

                //         return 'Inactive';
                //     }
                // }

                // Handle cases where loggedin_time is empty
                if (empty($value->loggedin_time)) {
                    return '-';
                }

                $loggedIn = Carbon::parse($value->loggedin_time);

                // Calculate the session length
                if (!empty($value->last_active_time)) {
                    $lastActive = Carbon::parse($value->last_active_time);

                    $sessionLength = $loggedIn->diffForHumans($lastActive, [
                        'parts' => 3, // Limit to 3 time parts like "1 hour 30 minutes"
                        'syntax' => Carbon::DIFF_ABSOLUTE, // Always positive difference
                    ]);

                    return $sessionLength;
                }

                return '-';
            }),
            Column::make('Status', 'loggedin_time')->format(function($column, $value, $row) {
                $currentTime = Carbon::now();

                // Check if last_active_time exists and is more than 1 hour ago
                if (!empty($value->last_active_time)) {
                    $lastActive = Carbon::parse($value->last_active_time);

                    if ($lastActive->diffInHours($currentTime) > 1) {
                        // Update the database record to set both fields to NULL
                        loggedInUsers::where('id', $value->id) // Assuming $row->id is the primary key
                            ->update([
                                'loggedin_time' => null,
                                'last_active_time' => null,
                            ]);

                        return 'Inactive';
                    }
                }

                // Handle cases where loggedin_time is empty
                if (empty($value->loggedin_time)) {
                    return '-';
                }

                $loggedIn = Carbon::parse($value->loggedin_time);

                // Calculate the session length
                if (!empty($value->last_active_time)) {
                    $lastActive = Carbon::parse($value->last_active_time);

                    $sessionLength = $loggedIn->diffForHumans($lastActive, [
                        'parts' => 3, // Limit to 3 time parts like "1 hour 30 minutes"
                        'syntax' => Carbon::DIFF_ABSOLUTE, // Always positive difference
                    ]);

                    return 'Active';
                }

                return '-';
            })
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return loggedInUsers::with(['getUser']);
    }
}
