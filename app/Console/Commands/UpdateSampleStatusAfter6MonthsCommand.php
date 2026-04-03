<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\PhlebotomyScreening;
use App\Models\Donor;
use App\Models\SampleInventory;
use App\Repositories\PhlebotomyScreeningRepository;
use App\Repositories\DonorRepository;
use DB;
use DateTime;

class UpdateSampleStatusAfter6MonthsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bloodbank:update_sample_status_after_6months_3years';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is used for the donors whose sample status based on SPE after the 6 months and ATYA after 3 years then those donors status and also inventory status need to udpate as well as';

    /** @var DonorRepository */
    private $donorRepository;

    /** @var PhlebotomyScreeningRepository */
    private $phlebotomyScreeningRepository;

    public $currentDate;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(DonorRepository $donorRepository, PhlebotomyScreeningRepository $phlebotomyScreeningRepository)
    {
        parent::__construct();
        $this->donorRepository = $donorRepository;
        $this->phlebotomyScreeningRepo = $phlebotomyScreeningRepository;
        $this->currentDate = new DateTime();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \Log::info("update_sample_status_after_6months Cron is Running ... !");

        DB::enableQueryLog();
        
        // get the list where SPE and sample_status = Positive result
        $phlebotomyScreeningsSPE = PhlebotomyScreening::where('sample_status', PhlebotomyScreening::POSITIVE)->where('spe_atya', '1')->get();

        $responseSPE = $this->updateSPESampleStatusesSixMonthsAgo($phlebotomyScreeningsSPE);

        // get the list ATYA samples
        $phlebotomyScreeningsATYA = PhlebotomyScreening::where('sample_status', PhlebotomyScreening::POSITIVE)->where('spe_atya', '2')->get();

        $responseATYA = $this->updateATYASampleStatusesThreeYearsAgo($phlebotomyScreeningsATYA);

        // get the list SPE and ATYA both samples
        $phlebotomyScreeningsSPEATYA = PhlebotomyScreening::where('sample_status', PhlebotomyScreening::POSITIVE)->where('spe_atya', '3')->get();

        $responseSPEATYA = $this->updateBothSampleStatuses($phlebotomyScreeningsSPEATYA);

        if($responseSPE == true && $responseATYA == true && $responseSPEATYA == true) {
            $this->success('SPE and ATYA status was updated');
        } else {
            $this->error('There was an error while udpating the status');
        }

        $this->info('bloodbank:update_sample_status_after_6months Command Run Successfully !');
        
        return Command::SUCCESS;
    }

    // pass the phlebotomyScreenings object into this method
    public function updateSPESampleStatusesSixMonthsAgo($phlebotomyScreeningsSPE) {

        if($phlebotomyScreeningsSPE != null && count($phlebotomyScreeningsSPE) > 0) {

            foreach ($phlebotomyScreeningsSPE as $phlebotomyScreeningSPE) {

                $createdAt = new DateTime($phlebotomyScreeningSPE->created_at);
                $visitId = $phlebotomyScreeningSPE->visitId;

                $interval = $createdAt->diff($this->currentDate);

                // if interval is greater than or equal to 6 months
                if ($interval->m >= 6) {

                    \Log::info("updateSPESampleStatusesSixMonthsAgo called: when interval is greater than or equal to 6 months");

                    // update phlebotomy sample status as destroyed
                    $updatedPhlebotomyScreeningSPE = $this->phlebotomyScreeningRepo->updatePhlebotomySampleStatus($visitId, 'destroyed');

                    \Log::info("updateSPESampleStatusesSixMonthsAgo called: the phelobotomy status is updated");

                    //get the donorID for update the donor status as "Applicant"
                    $donorId = getDonorId(null, $visitId);
                    if($donorId) {
                        $donor = $this->donorRepository->updateDonorStatus($donorId->donor->id);
                        \Log::info("updateSPESampleStatusesSixMonthsAgo called: the donor status is updated");
                    } else {
                        return $this->error('Donors is not found for this phlebotomy screenings.');
                        \Log::error("updateSPESampleStatusesSixMonthsAgo called: Donors is not found for this phlebotomy screenings.");
                    }
                    
                    // update the sample_inventories status as destroyed
                    $sampleInventories = SampleInventory::where('phlebotomy_screenings_id', $phlebotomyScreeningSPE->id)->update(['status' => SampleInventory::DESTROY]);
                    \Log::info("updateSPESampleStatusesSixMonthsAgo called: the sample_inventories status is updated");

                } else {
                    return $this->error('No records found which samples has created date is not Six months ago');
                    \Log::error("updateSPESampleStatusesSixMonthsAgo called: No records found which samples has created date is not Six months ago");
                }
            }
            if($updatedPhlebotomyScreeningSPE->wasChanged() == true && $donor->wasChanged() == true && $sampleInventories->wasChanged() == true) {
                return true;
            } else {
                return false;
            }
        } else {
            return $this->error('No SPE records found');
            \Log::error("updateSPESampleStatusesSixMonthsAgo called: No SPE records found");
        }
    }

    // pass the phlebotomyScreenings object into this method
    public function updateATYASampleStatusesThreeYearsAgo($phlebotomyScreeningsATYA) {

        if($phlebotomyScreeningsATYA != null && count($phlebotomyScreeningsATYA) > 0) {

            foreach ($phlebotomyScreeningsATYA as $phlebotomyScreeningATYA) {

                $createdAt = new DateTime($phlebotomyScreeningATYA->created_at);
                $visitId = $phlebotomyScreeningATYA->visitId;

                $interval = $createdAt->diff($this->currentDate);

                // if interval is greater than or equal to 3 years
                if ($interval->y >= 3) {

                    \Log::info("updateATYASampleStatusesThreeYearsAgo called: when interval is greater than or equal to 3 years");

                    // update phlebotomy sample status as pending
                    $updatedPhlebotomyScreeningATYA = $this->phlebotomyScreeningRepo->updatePhlebotomySampleStatus($visitId, 'on_hold');

                    \Log::info("updateATYASampleStatusesThreeYearsAgo called: the phelobotomy status is updated");

                    //get the donorID for update the donor status as "Qualified"
                    $donorId = getDonorId(null, $visitId);
                    if($donorId) {
                        $donor = $this->donorRepository->updateDonorStatus($donorId->donor->id, 'negative');
                        \Log::info("updateATYASampleStatusesThreeYearsAgo called: the donor status is updated");
                    } else {
                        return $this->error('Donors is not found for this phlebotomy screenings.');
                        \Log::error("updateATYASampleStatusesThreeYearsAgo called: Donors is not found for this phlebotomy screenings.");
                    }

                    // update the sample_inventories status as destroyed
                    $sampleInventories = SampleInventory::where('phlebotomy_screenings_id', $phlebotomyScreeningATYA->id)->update(['status' => SampleInventory::ON_HOLD]);
                    \Log::info("updateATYASampleStatusesThreeYearsAgo called: the sample_inventories status is updated");
                } else {
                    return $this->error('No records found which samples has created date is not 3 years ago');
                    \Log::error("updateATYASampleStatusesThreeYearsAgo called: No records found which samples has created date is not 3 years ago");
                }
            }
            if($updatedPhlebotomyScreeningATYA->wasChanged() == true && $donor->wasChanged() == true && $sampleInventories->wasChanged() == true) {
                return true;
            } else {
                return false;
            }
        } else {
            return $this->error('No ATYA records found');
            \Log::error("updateATYASampleStatusesThreeYearsAgo called: No ATYA records found");
        }
    }

    public function updateBothSampleStatuses($phlebotomyScreenings) {

        if($phlebotomyScreenings != null && count($phlebotomyScreenings) > 0) {

            foreach ($phlebotomyScreenings as $phlebotomyScreening) {

                $createdAt = new DateTime($phlebotomyScreening->created_at);
                $visitId = $phlebotomyScreening->visitId;

                $interval = $createdAt->diff($this->currentDate);
            
                $sampleInventories = SampleInventory::with('phlebotomy_screenings', 'donor')->where('phlebotomy_screenings_id', $phlebotomyScreening->id)->get();

                foreach ($sampleInventories as $sampleInventory) {

                    // If sample as SPE type
                    if($sampleInventory->sample_type == '1') {
                        \Log::info("updateBothSampleStatuses called: sample_type = SPE");
                        // if interval is greater than or equal to 6 months
                        if($interval->m >= 6) {
                            \Log::info("updateBothSampleStatuses called: when interval is greater than or equal to 6 months");
                            // update the sample_inventories status as Destroyed
                            SampleInventory::where('id', $sampleInventory->id)->update(['status' => SampleInventory::DESTROY]);
                            \Log::info("updateBothSampleStatuses called: sample_inventories status updated");

                            //udpate the donor status as Applicant
                            $donorId = getDonorId(null, $visitId);
                            if($donorId) {
                                $this->donorRepository->updateDonorStatus($donorId->donor->id);
                                \Log::info("updateBothSampleStatuses called: donor status updated");
                            }
                        }
                    } 
                    // If sample as ATYA type
                    if($sampleInventory->sample_type == '2') {
                        \Log::info("updateBothSampleStatuses called: sample_type = ATYA");
                        // if interval is greater than or equal to 3 years
                        if($interval->y >= 3) {
                            \Log::info("updateBothSampleStatuses called: when interval is greater than or equal to 3 years");
                            // update the sample_inventories status as on hold
                            SampleInventory::where('id', $sampleInventory->id)->update(['status' => SampleInventory::ON_HOLD]);
                            \Log::info("updateBothSampleStatuses called: sample_inventories status updated");

                            // update the phelobotomy sample status as on hold
                            $this->phlebotomyScreeningRepo->updatePhlebotomySampleStatus($visitId, 'on_hold');
                            \Log::info("updateBothSampleStatuses called: phelobotomy sample status updated");

                            //udpate the donor status as Qualified
                            $donorId = getDonorId(null, $visitId);
                            if($donorId) {
                                $donor = $this->donorRepository->updateDonorStatus($donorId->donor->id, 'negative');
                                \Log::info("updateBothSampleStatuses called: donor status updated");
                            }
                        }
                    }
                }
            }
        }else {
            return $this->error('No SPE and ATYA both records found');
            \Log::error("updateATYASampleStatusesThreeYearsAgo called: No SPE and ATYA both records found");
        }
    }
}
