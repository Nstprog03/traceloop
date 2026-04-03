@extends('layouts.app')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
@section('title')
    {{__('messages.forms')}}
@endsection
@section('content')
<style>
    .dataTables_filter {
        display: block !important;
    }
</style>
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:forms-table/>
            <!-- <table id="list" class="table table-striped">

                <thead>
                    <tr>
                        <th>FORM ID</th>
                        <th>FORM NAME</th>
                        <th>STATUS</th>
                        <th>CREATED AT</th>
                        <th>ACTION</th>
                    </tr>
                </thead>

                <tfoot class="d-none">
                    <tr>
                        <th>Form ID</th>
                        <th>Form Name</th>
                        <th></th>
                        <th>Age</th>
                        <th></th>
                    </tr>
                </tfoot>

                <tbody>
                    @foreach($data as $row)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('front.forms',$row->form_id) }}" class="mb-1 text-decoration-none fs-6" target="_blank">
                                            {{$row->form_id}}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('front.forms',$row->form_id) }}" class="mb-1 text-decoration-none fs-6" target="_blank">
                                            {{$row->form_name}}
                                        </a>

                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-check form-switch form-check-custom form-check-solid justify-content-center">
                                    <input class="form-check-input h-20px w-30px forms-statusbar" data-id="{{ $row->id}}" type="checkbox"
                                        value=""
                                            {{ !empty($row->status) && $row->status == "1" ? 'checked' : ''}}  />
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-column">
                                        {{$row->created_at}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('forms.accessby', $row->id)  }}" title="{{__('messages.common.edit') }}"
                                        class="btn px-1 text-primary fs-3 ps-0">
                                        <i class="fa-solid fa-key"></i>
                                    </a>
                                    <a href="{{ route('forms.edit', $row->id)  }}" title="{{__('messages.common.edit') }}"
                                        class="btn px-1 text-primary fs-3 ps-0">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ route('forms.show_single', ['form' => $row->id]) }}" title="{{ __('messages.common.show') }}" data-bs-toggle="tooltip"
                                        data-bs-original-title="{{ __('messages.common.show') }}"
                                        class="btn px-1 text-primary fs-3 user-edit-btn" data-id="{{$row->id}}">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" data-id="{{ $row->id }}" wire:key="{{$row->id}}" style="padding-top: 0;
                                    padding-right: 0 !important;"
                                        class="forms-delete-btn btn px-1 text-danger fs-3 ps-0">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                    <a title="Click to Regenerate QR code" href="javascript:void(0)"  data-id="{{ $row->form_id }}" wire:key="{{$row->form_id}}"
                                        class="forms-qrcode-btn btn px-1 text-info fs-3 ps-0">
                                        <i class="fa-solid fa-qrcode"></i><i class="fa-solid fa-refresh"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table> -->

        </div>
    </div>
@endsection

@push('js-scripts')
    <script>

        listenClick('.forms-delete-btn', function (event) {
            let questionRecordId = $(event.currentTarget).data('id')
            deleteItem(route('forms.destroy', questionRecordId), 'Form')
        })

        listenClick('.forms-statusbar', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'PUT',
                url: route('forms.status'),
                data: { id: recordId },
                success: function (result) {
                    displaySuccessMessage(result.message)
                },
            })
        })
        listenClick('.forms-qrcode-btn', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'POST',
                url: route('forms.qrcode'),
                data: { id: recordId },
                success: function (result) {
                    livewire.emit('refresh')
                    displaySuccessMessage(result.message)
                },
            })
        })

        listenClick('#regerateAll', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'POST',
                url: route('forms.qrcode'),
                data: { id: 'ALL' },
                success: function (result) {
                    livewire.emit('refresh')
                    displaySuccessMessage(result.message)
                },
            })
        })

    </script>
@endpush