@extends('layouts.app')
@section('title')
    {{__('messages.donors')}}
@endsection
@section('content')
    <div class="container-fluid px-2 px-md-4">
        <div class="card card-body mx-3 mx-md-4">
            
            <div class="card card-plain h-100">
                <div class="card-header pb-0 p-3">
                    <div class="row">
                        <div class="col-md-8 d-flex align-items-right">
                            <h6 class="mb-3">Donor Information</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    
                    <form>
                        <div class="row">
                            <div class="mb-3 col-md-3">
                                <label class="form-label">First Name</label>
                                <input wire:model.lazy="user.fname" type="text" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">Last Name</label>
                                <input wire:model.lazy="user.lname" type="text" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">Middle Name</label>
                                <input wire:model.lazy="user.mname" type="text" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">DOB (DD/MM/YYYY)</label>
                                <input wire:model.lazy="dob" type="date" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Address</label>
                                <input wire:model.lazy="address" type="text" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">State</label>
                                <input wire:model.lazy="state" type="text" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">Zip</label>
                                <input wire:model.lazy="zip" type="text" class="form-control border border-2 p-2">
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">SSN or Passport</label>
                                <input type="file" wire:model.lazy="identity" class="form-control border border-2 p-2">
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Finger Scan identification</label>
                                <input wire:model.lazy="finger" type="email" class="form-control border border-2 p-2">
                            </div>
                            
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Donor Photo</label>
                                <input type="file" wire:model.lazy="photo" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">Gender</label><br>
                                <input class="form-check-input" type="radio" name="gender" id="male"> Male
                                <input class="form-check-input" type="radio" name="gender" id="female"> Female
                            </div>

                            <div class="mb-3 col-md-3">
                                <label for="ethnicity" class="ms-0">Ethnicity</label>
                                <select wire:model.lazy="ethnicity" class="form-control border border-2 p-2" id="ethnicity">
                                   @foreach($getEthnicity as $key=>$value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                   @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col-md-3">
                                <label for="language" class="ms-0">Language</label>
                                <select wire:model.lazy="language" class="form-control border border-2 p-2" id="language">
                                    @foreach($getLanguage as $key=>$value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col-md-3">
                                <label for="donorprogram" class="ms-0">Donor Program</label>
                                <select wire:model.lazy="donorprogram" class="form-control border border-2 p-2" id="donorprogram">
                                    @foreach($getDonorprogram as $key=>$value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{isset($_GET['email']) ? $_GET['email'] : ''}}" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" value="{{isset($_GET['phone_number']) ? $_GET['phone_number'] : ''}}" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="floatingTextarea2">Allergies: (iodine, latex, or adhesives)</label>
                                <textarea class="form-control border border-2 p-2" placeholder="Allergies: (iodine, latex, or adhesives)" rows="2"></textarea>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="floatingTextarea2">Special Notes: (illiterate, hard of hearing, blind)</label>
                                <textarea class="form-control border border-2 p-2" placeholder="Special Notes: (illiterate, hard of hearing, blind)" rows="2"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn bg-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>   
@endsection
@push('js-scripts')
    <script>
        
        

    </script>
@endpush