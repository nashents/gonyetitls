<?php

namespace App\Http\Livewire\Applications;

use App\Exports\ApplicationsExport;
use App\Mail\AccountCreationMail;
use App\Models\Application;
use App\Models\Check;
use App\Models\Company;
use App\Models\Criterion;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\EmployeePosition;
use App\Models\JobPosting;
use App\Models\JobTitle;
use App\Models\Qualification;
use App\Models\RecruitmentCandidate;
use App\Models\RecruitmentCheck;
use App\Models\RecruitmentDecision;
use App\Models\RecruitmentQualification;
use App\Models\RecruitmentScore;
use App\Models\Role;
use App\Models\Stage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;

class Index extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Attachments / Reminders pop-ups (Applications\CandidateExtras) changed a count.
    protected $listeners = ['recruitmentExtrasChanged' => '$refresh'];

    public $search;
    protected $queryString = ['search'];
    public $from;
    public $to;
    protected $applications;
    public $application;
    public $application_filter;
    public $application_id;
    public $recruitment_candidate_id;
    public $date;
    public $notes;
    public $name;
    public $surname;
    public $email;
    public $phonenumber;
    public $gender;
    public $dob;
    public $idnumber;
    public $license_number;
    public $years_experience = 0;
    public $source;
    public $status = "Applied";
    public $screening_impression;
    public $next_step;
    public $job_postings;

    public $job_posting_id;
    public $status_contract_type; // contract type of the post behind the Update Status modal

    public $item_id;
    public $score_id;
    public $decision_id;
    public $check_id;
    public $category;
    public $selected_qualification_id;
    public $checks;
    public $criterions;
    public $criterion_id;
    public $stages;
    public $stage_id;
    public $qualifications;

    public $comments = [];
    public $check_attachment = [];
    public $check_name = [];
    public $result = [];

    public $existing_qualifications = [];
    public $existing_scores = [];
    public $existing_decisions  = [];
    public $existing_checks = [];
    public $current_comments = [];
    public $current_check_attachment = [];
    public $current_check_name = [];
    public $current_result = [];
    public $old_attachment = [];

    public $criterion = [];
    public $score = [];
    public $stage_name = [];
    public $weight = [];
    public $decision = [];
    public $final_decision;
    public $decision_comment;

    public $level = [];
    public $expires_at = [];
    public $certificate_path = [];
    public $date_awarded = [];
    public $qualification_id = [];
    public $qualification_status = [];
    public $old_certificate = [];

    public $current_criterion = [];
    public $current_score = [];
    public $current_stage_name = [];
    public $current_weight = [];
    public $current_decision = [];

    public $current_level = [];
    public $current_expires_at = [];
    public $current_certificate_path = [];
    public $current_date_awarded = [];
    public $current_qualification_id = [];
    public $current_qualification_status = [];

    public $inputs = [];
    public $i = 1;
    public $n = 1;

    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        array_push($this->inputs, $i);
    }

    public function remove($i)
    {
        unset($this->inputs[$i]);
    }

    public function mount(){
        $this->job_postings = JobPosting::orderBy('created_at','desc')->get();
        $this->checks = collect();
        $this->criterions = Criterion::orderBy('name','asc')->get();
        $this->stages = collect();
        $this->qualifications = collect();
        $this->application_filter = "created_at";
    }

    public function exportApplicationsCSV(Excel $excel){
        return $excel->download(new ApplicationsExport($this->from, $this->to,  $this->search, $this->application_filter), 'applications' .time().'.csv', Excel::CSV);
    }
    public function exportApplicationsPDF(Excel $excel){
        return $excel->download(new ApplicationsExport($this->from, $this->to,  $this->search, $this->application_filter), 'applications' .time().'.pdf', Excel::DOMPDF);
    }
    public function exportApplicationsExcel(Excel $excel){
        return $excel->download(new ApplicationsExport($this->from, $this->to,  $this->search, $this->application_filter), 'applications' .time().'.xlsx');
    }

    public function updated($value){
        $this->validateOnly($value);
    }

    private function resetInputFields(){

        $this->date = "";
        $this->notes = "";
        $this->source = "";
        $this->dob = "";
        $this->gender = "";
        $this->name = "";
        $this->surname = "";
        $this->email = "";
        $this->phonenumber = "";
        $this->license_number = "";
        $this->idnumber = "";
        $this->job_posting_id = "";
        $this->years_experience = "";
        $this->next_step = "";
        $this->screening_impression = "";
        $this->status = "";
        $this->item_id = Null;

        $this->check_name = [];
        $this->result = [];
        $this->comments = [];
        $this->check_attachment = [];
        $this->stage_name = [];
        $this->score = [];
        $this->criterion = [];
        $this->weight = [];
        $this->decision = [];
        $this->final_decision = null;
        $this->decision_comment = null;
        $this->decision_id = null;

        $this->level = [];
        $this->date_awarded = [];
        $this->expires_at = [];
        $this->qualification_id = [];
        $this->qualification_status = [];
        $this->certificate_path = [];

        $this->current_level = [];
        $this->current_date_awarded = [];
        $this->current_expires_at = [];
        $this->current_qualification_id = [];
        $this->current_qualification_status = [];
        $this->current_certificate_path = [];
        $this->old_certificate = [];

        $this->current_check_name = [];
        $this->current_result = [];
        $this->current_comments = [];
        $this->current_check_attachment = [];
        $this->current_stage_name = [];
        $this->current_score = [];
        $this->current_criterion = [];
        $this->current_weight = [];
        $this->current_decision = [];

        $this->existing_checks = [];
        $this->existing_decisions = [];
        $this->existing_scores = [];
        $this->existing_qualifications = [];

        $this->inputs = [];
    }

    protected $rules = [
        'date' => 'required',
    ];

    public function applicationNumber(){
        return $this->companyInitials() . 'AP' . str_pad(
            optional(Application::orderBy('id', 'desc')->first())->id + 1 ?: 1,
            5, "0", STR_PAD_LEFT
        );
    }

    /* ===========================================================
     |  Lock-gating: qualifications -> checks -> scores -> decisions
     * =========================================================== */

    private function gateBlocked($candidate, $relation, $message){
        if (!$candidate || $candidate->$relation()->count() == 0) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $message]);
            return true;
        }
        return false;
    }

    // Checks stay locked while any qualification is Rejected, until it's updated to Verified.
    private function qualificationsGateBlocked($candidate){
        if (!$candidate || $candidate->qualifications()->count() == 0) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Add at least one qualification before recording checks.')]);
            return true;
        }
        if ($candidate->qualifications()->whereRaw('LOWER(status) = ?', ['rejected'])->exists()) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('A rejected qualification is blocking checks. Update it to Verified first.')]);
            return true;
        }
        return false;
    }

    // Interviews stay locked unless every check result is Present, Pass or Available.
    private function checksGateBlocked($candidate){
        if (!$candidate || $candidate->checks()->count() == 0) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Complete checks before scoring this candidate.')]);
            return true;
        }
        $allowedResults = ['present', 'pass', 'available'];
        $hasBlockingResult = $candidate->checks->contains(fn ($check) => !in_array(strtolower((string) $check->result), $allowedResults));
        if ($hasBlockingResult) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('All checks must be Present, Pass or Available before scoring this candidate.')]);
            return true;
        }
        return false;
    }

    public function refresh($category){

        if($category == "checks"){
            $this->checks = Check::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Checks Refreshed Successfully!!.")]);
        }
        elseif($category == "stages"){
            $this->stages = Stage::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Stages Refreshed Successfully!!.")]);
        }
        elseif($category == "qualifications"){
            $this->qualifications = Qualification::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Qualifications Refreshed Successfully!!.")]);
        }
        elseif($category == "criterions"){
            $this->criterions = Criterion::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Criterions Refreshed Successfully!!.")]);
        }
    }

    public function removeShow($id, $category){
        $this->category = $category;
        $this->item_id = $id;
        $this->dispatchBrowserEvent('show-removeModal');
    }

    public function removeItem(){

        if(!isset($this->category)){
            return ;
        }

        if($this->category == "checks"){
            RecruitmentCheck::find($this->item_id)?->delete();
        }
        elseif($this->category == "scores"){
            RecruitmentScore::find($this->item_id)?->delete();
        }
        elseif($this->category == "decisions"){
            RecruitmentDecision::find($this->item_id)?->delete();
        }
        elseif($this->category == "qualifications"){
            RecruitmentQualification::find($this->item_id)?->delete();
        }

        $this->resetInputFields();
        $this->dispatchBrowserEvent('hide-removeModal');
        $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Item Deleted Successfully!!")]);
    }

    /* ----------------------- QUALIFICATIONS (step 1, always open) -------- */

    public function showQualifications($id){

        $this->recruitment_candidate_id = $id;

        $existingQualifications = RecruitmentQualification::where('candidate_id', $id)
            ->pluck('qualification_id')->toArray();

        $this->qualifications = Qualification::whereNotIn('id', $existingQualifications)
            ->orderBy('name', 'asc')->get();

        $this->dispatchBrowserEvent('show-qualificationModal');
    }

    public function addQualifications(){

        $this->validate([
            'qualification_id' => [
                'required',
                'exists:qualifications,id',
                Rule::unique('recruitment_qualifications')
                    ->where(fn ($query) => $query
                        ->where('candidate_id', $this->recruitment_candidate_id)
                        ->whereNull('deleted_at')
                    ),
            ],
        ]);

        if(isset($this->qualification_id)){
            foreach ($this->qualification_id as $key => $id) {

                $quali_id = $id;
                $level = $this->level[$key] ?? Null;
                $date_awarded = $this->date_awarded[$key] ?? Null;
                $expires_at = $this->expires_at[$key] ?? Null;
                $certificate_path = $this->certificate_path[$key] ?? Null;
                $status = $this->qualification_status[$key] ?? Null;

                $recruitment_qualification = new RecruitmentQualification;
                $recruitment_qualification->candidate_id = $this->recruitment_candidate_id;
                $recruitment_qualification->qualification_id = $quali_id;
                $recruitment_qualification->verified_by = Auth::user()->id;
                $recruitment_qualification->verified_at = now();
                $recruitment_qualification->level = $level;
                $recruitment_qualification->date_awarded = $date_awarded;
                $recruitment_qualification->expires_at = $expires_at;
                $recruitment_qualification->status = $status;
                if($certificate_path){
                    $recruitment_qualification->certificate_path = $this->storeUpload($certificate_path);
                }

                $recruitment_qualification->save();

                $this->dispatchBrowserEvent('hide-qualificationModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Recruitment Qualifications Added Successfully!!")]);
            }
        }
    }

    public function showEditQualifications($id){

        $this->recruitment_candidate_id = $id;
        $candidate = RecruitmentCandidate::find($id);
        $this->existing_qualifications = $candidate->qualifications;
        if ($this->existing_qualifications) {
            foreach ($this->existing_qualifications as $qualification) {
                $this->current_qualification_id[] = $qualification->qualification_id;
                $this->current_level[] = $qualification->level;
                $this->current_date_awarded[] = $qualification->date_awarded;
                $this->current_expires_at[] = $qualification->expires_at;
                $this->current_qualification_status[] = $qualification->status;
                $this->old_certificate[] = $qualification->certificate_path;
            }
        }
        $this->qualifications = Qualification::orderBy('name', 'asc')->get();

        $this->dispatchBrowserEvent('show-qualificationEditModal');
    }

    public function updateQualifications(){

        if(isset($this->existing_qualifications)){

            foreach ($this->existing_qualifications as $key => $existing_qualification) {

                $qualification_id = $this->current_qualification_id[$key] ?? Null;
                $status = $this->current_qualification_status[$key] ?? Null;
                $level = $this->current_level[$key] ?? Null;
                $date_awarded = $this->current_date_awarded[$key] ?? Null;
                $expires_at = $this->current_expires_at[$key] ?? Null;
                $certificate_path = $this->current_certificate_path[$key] ?? Null;

                $recruitment_qualification = RecruitmentQualification::find($existing_qualification->id);
                $recruitment_qualification->candidate_id = $this->recruitment_candidate_id;
                $recruitment_qualification->qualification_id = $qualification_id;
                $recruitment_qualification->verified_by = Auth::user()->id;
                $recruitment_qualification->verified_at = now();
                $recruitment_qualification->level = $level;
                $recruitment_qualification->date_awarded = $date_awarded;
                $recruitment_qualification->expires_at = $expires_at;
                $recruitment_qualification->status = $status;
                if($certificate_path){
                    $recruitment_qualification->certificate_path = $this->storeUpload($certificate_path);
                }

                $recruitment_qualification->update();
            }
        }

        $this->dispatchBrowserEvent('hide-qualificationEditModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Recruitment Qualifications Updated Successfully!!")]);
    }

    /* ----------------------- CHECKS (step 2, needs qualifications) ------- */

    public function showChecks($id){

        $candidate = RecruitmentCandidate::find($id);
        if ($this->qualificationsGateBlocked($candidate)) {
            return;
        }

        $this->recruitment_candidate_id = $id;

        $existingChecks = RecruitmentCheck::where('candidate_id', $id)->pluck('type')->toArray();

        $this->checks = Check::whereNotIn('name', $existingChecks)
            ->orderBy('name', 'asc')->get();

        $this->dispatchBrowserEvent('show-checkModal');
    }

    public function addChecks(){
        if(isset($this->check_name)){
            foreach ($this->check_name as $key => $name) {

                $type = $name;
                $result = $this->result[$key] ?? Null;
                $comments = $this->comments[$key] ?? Null;
                $attachment = $this->check_attachment[$key] ?? Null;

                $recruitment_check = new RecruitmentCheck;
                $recruitment_check->candidate_id = $this->recruitment_candidate_id;
                $recruitment_check->checked_by = Auth::user()->id;
                $recruitment_check->type = $type;
                $recruitment_check->result = $result;
                $recruitment_check->checked_at = now();
                $recruitment_check->comment = $comments;

                if($attachment){
                    $recruitment_check->attachment_path = $this->storeUpload($attachment);
                }

                $recruitment_check->save();

                $this->dispatchBrowserEvent('hide-checkModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Recruitment Check Uploaded Successfully!!")]);
            }
        }
    }

    public function showEditChecks($id){

        $this->recruitment_candidate_id = $id;
        $candidate = RecruitmentCandidate::find($id);
        $this->existing_checks = $candidate->checks;
        if ($this->existing_checks) {
            foreach ($this->existing_checks as $check) {
                $this->current_check_name[] = $check->type;
                $this->current_result[] = $check->result;
                $this->current_comments[] = $check->comment;
                $this->old_attachment[] = $check->attachment_path;
            }
        }
        $this->checks = Check::orderBy('name', 'asc')->get();

        $this->dispatchBrowserEvent('show-checkEditModal');
    }

    public function updateChecks(){

        if(isset($this->existing_checks)){

            foreach ($this->existing_checks as $key => $check) {

                $type = $this->current_check_name[$key];
                $result = $this->current_result[$key] ?? Null;
                $comments = $this->current_comments[$key] ?? Null;
                $attachment = $this->current_check_attachment[$key] ?? Null;

                $recruitment_check = RecruitmentCheck::find($check->id);
                $recruitment_check->candidate_id = $this->recruitment_candidate_id;
                $recruitment_check->checked_by = Auth::user()->id;
                $recruitment_check->type = $type;
                $recruitment_check->result = $result;
                $recruitment_check->checked_at = now();
                $recruitment_check->comment = $comments;

                if($attachment){
                    $recruitment_check->attachment_path = $this->storeUpload($attachment);
                }

                $recruitment_check->update();
            }

            $this->dispatchBrowserEvent('hide-checkEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Recruitment Checks Updated Successfully!!")]);
        }
    }

    /* ----------------------- SCORES (step 3, needs checks) --------------- */

    public function showScores($id){

        $candidate = RecruitmentCandidate::find($id);
        if ($this->checksGateBlocked($candidate)) {
            return;
        }

        $this->recruitment_candidate_id = $id;

        $existingStages = RecruitmentScore::where('candidate_id', $id)->pluck('stage')->toArray();

        $this->stages = Stage::whereNotIn('name', $existingStages)
            ->orderBy('name', 'asc')->get();

        $this->dispatchBrowserEvent('show-stageModal');
    }

    public function addScores(){

        if(isset($this->stage_name)){


            foreach ($this->stage_name as $key => $name) {

                $recruitment_score = new RecruitmentScore;
                $recruitment_score->candidate_id = $this->recruitment_candidate_id;
                $recruitment_score->scored_by = Auth::user()->id;
                $recruitment_score->stage = $name;
                $recruitment_score->criterion = $this->criterion[$key] ?? 0;
                $recruitment_score->weight = $this->weight[$key] ?? 0;
                $recruitment_score->score_percent = $this->score[$key] ?? Null;
                $recruitment_score->comment = $this->comments[$key] ?? Null;
                $recruitment_score->save();

               
            }
                $this->dispatchBrowserEvent('hide-stageModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Recruitment Interview Scored Successfully!!")]);      
        }

    }

    public function showEditScores($id){

        $this->recruitment_candidate_id = $id;
        $candidate = RecruitmentCandidate::find($id);
        $this->existing_scores = $candidate->scores;
        if ($this->existing_scores) {
            foreach ($this->existing_scores as $score) {
                $this->current_stage_name[] = $score->stage;
                $this->current_criterion[] = $score->criterion;
                $this->current_comments[] = $score->comment;
                $this->current_weight[] = $score->weight;
                $this->current_score[] = $score->score_percent;
            }
        }
        $this->stages = Stage::orderBy('name', 'asc')->get();

        $this->dispatchBrowserEvent('show-stageEditModal');
    }

    public function updateScores(){

        if(isset($this->existing_scores)){
            foreach ($this->existing_scores as $key => $score) {

                $stage = $this->current_stage_name[$key] ?? Null;
                $criterion = $this->current_criterion[$key] ?? Null;
                $comments = $this->current_comments[$key] ?? Null;
                $weight = $this->current_weight[$key] ?? Null;
                $score_value = $this->current_score[$key] ?? Null;

                $recruitment_score = RecruitmentScore::find($score?->id);
                if($recruitment_score){
                    $recruitment_score->candidate_id = $this->recruitment_candidate_id;
                    $recruitment_score->scored_by = Auth::user()->id;
                    $recruitment_score->stage = $stage;
                    $recruitment_score->criterion = $criterion;
                    $recruitment_score->weight = $weight;
                    $recruitment_score->score_percent = $score_value;
                    $recruitment_score->comment = $comments;
                    $recruitment_score->update();
                }
            }
        }

        if(isset($this->stage_name)){
            foreach ($this->stage_name as $key => $name) {

                $recruitment_score = new RecruitmentScore;
                $recruitment_score->candidate_id = $this->recruitment_candidate_id;
                $recruitment_score->scored_by = Auth::user()->id;
                $recruitment_score->stage = $name;
                $recruitment_score->criterion = $this->criterion[$key] ?? Null;
                $recruitment_score->weight = $this->weight[$key] ?? Null;
                $recruitment_score->score_percent = $this->score[$key] ?? Null;
                $recruitment_score->comment = $this->comments[$key] ?? Null;
                $recruitment_score->save();
            }
        }

        $this->dispatchBrowserEvent('hide-stageEditModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Recruitment Stages Scores Updated Successfully!!")]);
    }

    /* ----------------------- DECISIONS (step 4, needs passing scores) ---- */

    // One overall decision per candidate (not per stage). It unlocks only once
    // the average interview score reaches the company's pass score (HR Config).
    private function decisionGateBlocked($candidate){
        if ($this->gateBlocked($candidate, 'scores', 'Score the candidate before making a decision.')) {
            return true;
        }
        $candidate->loadMissing('scores');
        $average = $candidate->averageInterviewScore();
        $pass = $candidate->interviewPassScore();
        if ($average === null || $average < $pass) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => 'Average interview score is ' . ($average === null ? 'not captured' : rtrim(rtrim(number_format($average, 2), '0'), '.') . '%')
                    . '. The Management Decision unlocks at ' . rtrim(rtrim(number_format($pass, 2), '0'), '.') . '%.',
            ]);
            return true;
        }
        return false;
    }

    public function showDecisions($id){

        $candidate = RecruitmentCandidate::find($id);
        if ($this->decisionGateBlocked($candidate)) {
            return;
        }

        $this->resetInputFields();
        $this->recruitment_candidate_id = $id;

        $existing = $candidate->latestDecision();
        $this->decision_id = $existing?->id;
        $this->final_decision = $existing?->decision;
        $this->decision_comment = $existing?->comment;

        $this->dispatchBrowserEvent('show-decisionModal');
    }

    // Kept for old links: editing goes through the same single-decision modal.
    public function showEditDecisions($id){
        $this->showDecisions($id);
    }

    public function saveDecision(){

        $this->validate([
            'final_decision' => 'required|in:Engage,Fail',
            'decision_comment' => 'nullable|string',
        ], [
            'final_decision.required' => 'Select a decision.',
        ]);

        $candidate = RecruitmentCandidate::find($this->recruitment_candidate_id);
        if ($this->decisionGateBlocked($candidate)) {
            return;
        }

        $recruitment_decision = $this->decision_id ? RecruitmentDecision::find($this->decision_id) : null;
        if (!$recruitment_decision || (int) $recruitment_decision->candidate_id !== (int) $candidate->id) {
            $recruitment_decision = new RecruitmentDecision;
            $recruitment_decision->candidate_id = $candidate->id;
        }
        $recruitment_decision->decided_by = Auth::user()->id;
        $recruitment_decision->decided_at = now();
        $recruitment_decision->stage = null;
        $recruitment_decision->decision = $this->final_decision;
        $recruitment_decision->comment = $this->decision_comment ?: null;
        $recruitment_decision->save();

        $this->applyDecisionOutcome();

        $this->dispatchBrowserEvent('hide-decisionModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Management Decision Saved Successfully!!")]);
    }

    /* ===========================================================
     |  Auto-provisioning of Employee / Driver on Contracted|Hired
     * =========================================================== */

    // Promote candidate status from the management decision (Engage/Fail), then provision.
    private function applyDecisionOutcome(){
        $candidate = RecruitmentCandidate::find($this->recruitment_candidate_id);
        if(!$candidate) return;

        // One overall decision per candidate: the latest one counts.
        $decision = strtolower((string) $candidate->latestDecision()?->decision);

        if($decision === 'fail')            $candidate->status = 'Declined';
        elseif($decision === 'engage'){
            // Don't pull a Contracted/Hired candidate back to Engaged on a re-save.
            if(in_array($candidate->status, ['Contracted','Hired'])) return;
            $candidate->status = 'Engaged';
        }
        else return;

        $candidate->save();
        $this->provisionStaff($candidate);
    }

    private function companyInitials(){
        $company = Auth::user()->company ?? optional(Auth::user()->employee)->company;
        $words = explode(' ', trim($company?->name ?? ''));
        return isset($words[1][0]) ? $words[0][0].$words[1][0] : ($words[0][0] ?? 'X');
    }

    private function generatePIN(){
        return (string) random_int(100000, 999999);
    }

    private function employeeNumber(){
        $n = (optional(Employee::orderBy('id','desc')->first())->id ?? 0) + 1;
        return $this->companyInitials().'EMP'.str_pad($n, 5, "0", STR_PAD_LEFT);
    }

    private function driverNumber(){
        $n = (optional(Driver::orderBy('id','desc')->first())->id ?? 0) + 1;
        return $this->companyInitials().'DRV'.str_pad($n, 5, "0", STR_PAD_LEFT);
    }

    // Driver if the posting's job title contains "driver", else fall back to a present licence.
    private function isDriverCandidate($candidate){
        $application = Application::with('job_posting.job_title')->find($candidate->application_id);
        $title = strtolower(optional(optional(optional($application)->job_posting)->job_title)->title ?? '');
        if($title !== '') return str_contains($title, 'driver');
        return !empty($candidate->drivers_license_number);
    }

    private function provisionStaff($candidate){

        if(!$candidate || !in_array($candidate->status, ['Contracted','Hired'])) return;
        if($candidate->employee_id) return; // idempotent: already provisioned

        $isDriver = $this->isDriverCandidate($candidate);
        $hasEmail = $candidate->email && filter_var($candidate->email, FILTER_VALIDATE_EMAIL);

        DB::transaction(function () use ($candidate, $isDriver, $hasEmail) {

            $pin = $this->generatePIN();

            $user = new User;
            $user->name = $candidate->first_name;
            $user->surname = $candidate->last_name;
            $user->category = $isDriver ? 'driver' : 'employee';
            $user->email = $candidate->email;
            $user->phonenumber = $candidate->phone;
            $user->use_email_as_username = $hasEmail;
            $user->username = $hasEmail ? $candidate->email : $candidate->phone;
            $user->password = Hash::make($pin);
            $user->save();

            $role = Role::where('name', $isDriver ? 'Driver' : 'Employee')->first();
            if($role){ $user->roles()->sync([$role->id]); }

            $jobTitle = optional(optional(
                Application::with('job_posting.job_title')->find($candidate->application_id)
            )->job_posting)->job_title;

            $employee = new Employee;
            $employee->company_id = $candidate->company_id;
            $employee->creator_id = Auth::id();
            $employee->user_id = $user->id;
            $employee->employee_number = $this->employeeNumber();
            $employee->name = $candidate->first_name;
            $employee->surname = $candidate->last_name;
            $employee->phonenumber = $candidate->phone;
            $employee->email = $candidate->email;
            $employee->pin = $pin;
            $employee->gender = $candidate->gender;
            $employee->dob = $candidate->dob;
            $employee->idnumber = $candidate->national_id;
            $employee->post = $jobTitle?->title;
            $employee->start_date = now()->toDateString();
            $posting = optional(Application::with('job_posting')->find($candidate->application_id))->job_posting;
            if (self::onboardStatusFor($posting?->contract_type) === 'Contracted' && is_numeric($posting?->duration) && (float) $posting->duration > 0) {
                $employee->duration = $posting->duration;
                $employee->end_date = now()->addMonthsNoOverflow((int) ceil((float) $posting->duration))->toDateString();
            }
            $employee->save();

            $position = new EmployeePosition;
            $position->employee_id = $employee->id;
            $position->job_title_id = $jobTitle?->id;
            $position->branch_id = $employee->branch_id ?? Null;
            $position->grade_id = $employee->grade_id ?? Null;
            $position->start_date = $employee->start_date;
            $position->changed_by = Auth::id();
            $position->change_reason = "Appointment";
            $position->remarks = "Recruitment Onboarding";
            $position->save();

            $candidate->employee_id = $employee->id;

            if($isDriver){
                $driver = new Driver;
                $driver->creator_id = Auth::id();
                $driver->employee_id = $employee->id;
                $driver->user_id = $user->id;
                $driver->driver_number = $this->driverNumber();
                $driver->license_number = $candidate->drivers_license_number;
                $driver->experience = $candidate->years_experience;
                $driver->status = 1;
                $driver->save();

                $candidate->driver_id = $driver->id;
            }

            $candidate->save();

            if($hasEmail){
                $company = Company::find($candidate->company_id)
                    ?? (Auth::user()->company ?? optional(Auth::user()->employee)->company);
                Mail::to($candidate->email)->send(new AccountCreationMail($user, $company, $pin));
            }
        });

        $this->dispatchBrowserEvent('alert', [
            'type'    => 'success',
            'message' => ($isDriver ? 'Driver' : 'Employee') . ' record auto-created for '
                         . $candidate->first_name . ' ' . $candidate->last_name . '.',
        ]);
    }

    /* ===========================================================
     |  Onboarding status follows the post's contract type:
     |  Fixed Term post -> Contracted, Full Time post -> Hired.
     * =========================================================== */

    public static function onboardStatusFor(?string $contractType): ?string
    {
        $type = strtolower(trim((string) $contractType));
        if ($type === 'fixed term') return 'Contracted';
        if ($type === 'full time')  return 'Hired';
        return null; // post has no contract type: either is allowed
    }

    private function postingContractType($jobPostingId): ?string
    {
        return $jobPostingId ? JobPosting::whereKey($jobPostingId)->value('contract_type') : null;
    }

    // Adds a validation error and returns true when Contracted/Hired doesn't match the post.
    private function onboardStatusMismatch($status, ?string $contractType): bool
    {
        if (!in_array($status, ['Contracted', 'Hired'])) return false;
        $expected = self::onboardStatusFor($contractType);
        if ($expected && $expected !== $status) {
            $this->addError('status', "This post is {$contractType}, so the onboarding status must be {$expected}, not {$status}.");
            return true;
        }
        return false;
    }

    // Centralised, reusable Livewire upload handler.
    private function storeUpload($file){
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $fileNameToStore = $filename . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('/documents', $fileNameToStore, 'my_files');
        return $fileNameToStore;
    }

    /* ===========================================================
     |  Application CRUD
     * =========================================================== */

    public function store(){

        if ($this->onboardStatusMismatch($this->status, $this->postingContractType($this->job_posting_id))) {
            return;
        }

        DB::transaction(function () {

            $this->validate();

            $application = new Application();
            $application->application_number = $this->applicationNumber();
            $application->user_id = Auth::user()->id;
            $application->date = $this->date;
            $application->notes = $this->notes;
            $application->job_posting_id = $this->job_posting_id;
            $application->save();

            $recruitment_candidate = new RecruitmentCandidate;
            $recruitment_candidate->company_id = Auth::user()->employee->company_id;
            $recruitment_candidate->created_by = Auth::user()->id;
            $recruitment_candidate->application_id = $application->id;
            $recruitment_candidate->applied_at = $this->date;
            $recruitment_candidate->first_name = $this->name;
            $recruitment_candidate->last_name = $this->surname;
            $recruitment_candidate->gender = $this->gender;
            $recruitment_candidate->dob = $this->dob;
            $recruitment_candidate->age = Carbon::parse($this->dob)->age;
            $recruitment_candidate->email = $this->email;
            $recruitment_candidate->phone = $this->phonenumber;
            $recruitment_candidate->source = $this->source;
            $recruitment_candidate->national_id = $this->idnumber;
            $recruitment_candidate->drivers_license_number = $this->license_number;
            $recruitment_candidate->years_experience = $this->years_experience;
            $recruitment_candidate->status = $this->status;
            $recruitment_candidate->notes = $this->notes;
            $recruitment_candidate->save();

            $this->provisionStaff($recruitment_candidate);

            $this->dispatchBrowserEvent('hide-applicationModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Application Created Successfully!!")]);
        });
    }

    public function edit($id){

        $application = Application::find($id);
        $candidate = $application?->recruitment_candidate;
        $this->date = $application->date;
        $this->application_id = $application->id;
        $this->job_posting_id = $application->job_posting_id;
        $this->notes = $application->notes;
        $this->name = $candidate->first_name;
        $this->surname = $candidate->last_name;
        $this->idnumber = $candidate->national_id;
        $this->license_number = $candidate->drivers_license_number;
        $this->years_experience = $candidate->years_experience;
        $this->phonenumber = $candidate->phone;
        $this->email = $candidate->email;
        $this->dob = $candidate->dob->format('Y-m-d');
        $this->gender = $candidate->gender;
        $this->source = $candidate->source;
        $this->status = $candidate->status;

        $this->dispatchBrowserEvent('show-applicationEditModal');
    }

    public function update(){

        if ($this->onboardStatusMismatch($this->status, $this->postingContractType($this->job_posting_id))) {
            return;
        }

        DB::transaction(function () {

            $this->validate();

            $application = Application::find($this->application_id);
            $application->date = $this->date;
            $application->notes = $this->notes;
            $application->job_posting_id = $this->job_posting_id;
            $application->save();

            $recruitment_candidate = RecruitmentCandidate::where('application_id', $application->id)->first();
            if($recruitment_candidate){
                $recruitment_candidate->application_id = $application->id;
                $recruitment_candidate->applied_at = $this->date;
                $recruitment_candidate->first_name = $this->name;
                $recruitment_candidate->last_name = $this->surname;
                $recruitment_candidate->gender = $this->gender;
                $recruitment_candidate->dob = $this->dob;
                $recruitment_candidate->age = Carbon::parse($this->dob)->age;
                $recruitment_candidate->email = $this->email;
                $recruitment_candidate->phone = $this->phonenumber;
                $recruitment_candidate->source = $this->source;
                $recruitment_candidate->national_id = $this->idnumber;
                $recruitment_candidate->drivers_license_number = $this->license_number;
                $recruitment_candidate->years_experience = $this->years_experience;
                $recruitment_candidate->status = $this->status;
                $recruitment_candidate->notes = $this->notes;
                $recruitment_candidate->update();

                $this->provisionStaff($recruitment_candidate);
            }

            $this->dispatchBrowserEvent('hide-applicationEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Application Register Update Successfully!!")]);
        });
    }

    /* ----------------------- Quick status update (file status) ----------- */

    public function showUpdateStatus($id){
        $candidate = RecruitmentCandidate::find($id);
        if(!$candidate) return;

        $this->recruitment_candidate_id = $id;
        $this->status = $candidate->status;
        $this->status_contract_type = $this->postingContractType(Application::whereKey($candidate->application_id)->value('job_posting_id'));

        $this->dispatchBrowserEvent('show-statusModal');
    }

    public function updateStatus(){
        $this->validate(['status' => 'required']);

        $candidate = RecruitmentCandidate::find($this->recruitment_candidate_id);
        if ($candidate && $this->onboardStatusMismatch($this->status, $this->postingContractType(Application::whereKey($candidate->application_id)->value('job_posting_id')))) {
            return;
        }
        if($candidate){
            $candidate->status = $this->status;
            $candidate->save();

            $this->provisionStaff($candidate);
        }

        $this->dispatchBrowserEvent('hide-statusModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Status Updated Successfully!!")]);
    }

    public function delete($id){
        $this->application_id = $id;
        $this->dispatchBrowserEvent('show-deleteModal');
    }

    public function destroy(){
        $application = Application::find($this->application_id);
        $recruitment_candidate = $application?->recruitment_candidate;
        $recruitment_candidate?->checks()->delete();
        $recruitment_candidate?->decisions()->delete();
        $recruitment_candidate?->qualifications()->delete();
        $recruitment_candidate?->scores()->delete();
        $recruitment_candidate?->reminders()->delete();
        $recruitment_candidate?->delete();
        $application?->delete();
        $this->dispatchBrowserEvent('hide-deleteModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',['type'=>'success','message'=>\App\Support\Localization::msg("Application Deleted Successfully!!")]);
    }

    public function render()
    {
        $search = trim($this->search);

        $applications = Application::query()
            ->withCount('documents')
            ->with([
                'job_posting.job_title',
                'recruitment_candidate' => fn ($q) => $q->withCount([
                    'reminders as open_reminders_count' => fn ($r) => $r->where('status', 'open'),
                    'reminders as overdue_reminders_count' => fn ($r) => $r->where('status', 'open')->whereDate('due_at', '<', now()->toDateString()),
                ]),
                'recruitment_candidate.qualifications.qualification',
                'recruitment_candidate.checks',
                'recruitment_candidate.scores',
                'recruitment_candidate.decisions',
                'recruitment_candidate.company',
            ])
            ->when($this->from || $this->to, function ($q) {
                $from = $this->from ? Carbon::parse($this->from)->startOfDay() : null;
                $to   = $this->to   ? Carbon::parse($this->to)->endOfDay()   : null;

                if ($from && $to) {
                    $q->whereBetween('date', [$from, $to]);
                } elseif ($from) {
                    $q->where('date', '>=', $from);
                } else {
                    $q->where('date', '<=', $to);
                }
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->whereHas('job_posting', function ($d) use ($search) {
                        $d->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                          ->orWhere('surname', 'like', "%{$search}%")
                          ->orWhereRaw("CONCAT(name,' ',surname) LIKE ?", ["%{$search}%"]);
                    })
                    ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(created_at, '%H:%i') LIKE ?", ["%{$search}%"]);
                });
            })
            ->orderBy($this->application_filter, 'desc')
            ->paginate(10);

        return view('livewire.applications.index', [
            'applications' => $applications,
        ]);
    }
}
