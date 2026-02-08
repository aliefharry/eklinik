@extends('layouts.app')

@section('title', 'Doctor Management')

@section('content')

<!--begin::Toolbar-->

<div class="toolbar py-5" id="kt_toolbar">
    <div class="container-xxl d-flex flex-stack">
        <div class="page-title">
            <h1 class="fw-bold fs-3">Doctors List</h1>
            <ul class="breadcrumb fs-7 fw-semibold text-gray-600">
                <li class="breadcrumb-item">Master</li>
                <li class="breadcrumb-item text-gray-500">Doctors</li>
            </ul>
        </div>

        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_user">
                        <i class="ki-duotone ki-plus fs-2"></i>Add Doctor</button>
        </div>
    </div>
</div>

<div class="modal fade" id="kt_modal_add_user" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_add_user_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">Add Doctor</h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close">
                    <i class="ki-duotone ki-cross fs-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body px-5 my-7">
                <!--begin::Form-->
                <form id="kt_modal_add_user_form" class="form add_user" action="#">
                    @csrf
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_add_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="d-block fw-semibold fs-6 mb-5">Avatar</label>
                            <!--end::Label-->
                            <!--begin::Image placeholder-->
                            <style>.image-input-placeholder { background-image: url('assets/media/svg/files/blank-image.svg'); } [data-bs-theme="dark"] .image-input-placeholder { background-image: url('assets/media/svg/files/blank-image-dark.svg'); }</style>
                            <!--end::Image placeholder-->
                            <!--begin::Image input-->
                            <div class="image-input image-input-outline image-input-placeholder" data-kt-image-input="true">
                                <!--begin::Preview existing avatar-->
                                <div class="image-input-wrapper w-125px h-125px" style="background-image: url(assets/media/avatars/300-6.jpg);"></div>
                                <!--end::Preview existing avatar-->
                                <!--begin::Label-->
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="ki-duotone ki-pencil fs-7">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <!--begin::Inputs-->
                                    <input type="file" name="user_avatar" accept=".png, .jpg, .jpeg" />
                                    <input type="hidden" name="avatar_remove" />
                                    <!--end::Inputs-->
                                </label>
                                <!--end::Label-->
                                <!--begin::Cancel-->
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                    <i class="ki-duotone ki-cross fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <!--end::Cancel-->
                                <!--begin::Remove-->
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                    <i class="ki-duotone ki-cross fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <!--end::Remove-->
                            </div>
                            <!--end::Image input-->
                            <!--begin::Hint-->
                            <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                            <!--end::Hint-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Username</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" name="user_username" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Username" />
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Full Name</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" name="user_fullname" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Full name" />
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Email</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="email" name="user_email" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="example@gmail.com"/>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Phone Number</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" name="user_phone" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="08123214455" />
                            <!--end::Input-->
                        </div>
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">SIP Number</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" name="user_sipnumber" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Enter SIP Number" />
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="fs-6 fw-semibold mb-2">
                                <span class="required">Specialization</span>
                                <span class="ms-1" data-bs-toggle="tooltip" title="Country of origination">
                                    <i class="ki-duotone ki-information fs-7">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select name="user_specialization" aria-label="Select a Specialization" data-control="select2" data-placeholder="Select a Specialization..." data-dropdown-parent="#kt_modal_add_user" class="form-select form-select-solid fw-bold">
                                <option value="">Select a Specialization...</option>
                                @foreach($specialization as $dataSpecialization)
                                    <option value="{{$dataSpecialization->id}}">{{Str::upper($dataSpecialization->name)}}</option>
                                @endforeach
                            </select>
                            <!--end::Input-->
                        </div>
                        <div class="fv-row mb-9">
                            <!--begin::Label-->
                            <label class="fs-6 fw-semibold mb-2 required">BirthDate</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" class="form-control form-control-solid" placeholder="Pick date" id="birthdate" name="user_birthdate"/>
                            <!--end::Input-->
                        </div>
                        <!--begin::Input group-->
                        <div class="mb-5">
                            <label class="form-label">Address</label>
                            <textarea class="form-control form-control-solid" name="user_address" rows="3" placeholder="Enter address"></textarea>
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="mb-5">
                            <select class="form-select form-select-solid select2"
                                    name="user_role"
                                    data-placeholder="Select Specialization">
                                
                                <option></option> <!-- PENTING: kosong, tanpa text -->

                                @foreach($specialization as $dataSpecialization)
                                    <option value="{{ $dataSpecialization->id }}">
                                        {{ strtoupper($dataSpecialization->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->
                    <!--begin::Actions-->
                    <div class="text-center pt-10">
                        <button type="reset" class="btn btn-light me-3" data-kt-users-modal-action="cancel">Discard</button>
                        <button type="submit" class="btn btn-primary add_user_btn" >
                            <span class="indicator-label">Submit</span>
                            <span class="indicator-progress">Please wait... 
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                    <!--end::Actions-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
    
<!--end::Toolbar-->

<!--begin::Content-->
<div class="container-xxl">
    <div class="card">
        <div class="card-body py-4">
            <input type="text"
            id="doctorSearch"
            class="form-control form-control-solid w-250px"
            placeholder="Search doctor..." />

            <table id="kt_table_doctors"
                   class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                <tr class="text-start text-muted fw-bold fs-7 text-uppercase">
                    <th>Doctor</th>
                    <th>Email</th>
                    <th>Specialization</th>
                    <th>Poli</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>

        </div>
    </div>
</div>
<!--end::Content-->

@endsection
@push('scripts')
<script>
document.getElementById('doctorSearch').addEventListener('keyup', function () {
    doctorTable.search(this.value).draw();
});

document.addEventListener('DOMContentLoaded', function () {

    window.doctorTable = $('#kt_table_doctors').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('doctors.datatable') }}",

        columns: [
            { data: 'doctor', name: 'user.detail.full_name' },
            { data: 'email', name: 'user.email' },
            { data: 'specialization', name: 'specialization.name' },
            { data: 'poli', orderable: false, searchable: false },
            { data: 'status', orderable: false, searchable: false },
            {
                data: 'actions',
                orderable: false,
                searchable: false,
                className: 'text-end'
            }
        ],

        drawCallback: function () {
            // WAJIB untuk dropdown Metronic
            KTMenu.createInstances();
        }
    });

});

document.querySelectorAll('[data-kt-users-modal-action="cancel"]').forEach(btn => {
    btn.addEventListener("click", function(e) {
        e.preventDefault();

        $("#kt_modal_add_user").modal("hide");

        let form = document.querySelector("#kt_modal_add_user_form");
        if (form) form.reset();
    });
});

document.addEventListener("DOMContentLoaded", function () {

    let form = document.querySelector(".add_user");
    if (!form) {
        console.warn("Form .add_user tidak ditemukan");
        return;
    }

    console.log("Form ditemukan — AJAX aktif!");

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        let submitBtn = document.querySelector(".add_user_btn");
        let formData = new FormData(form);

        submitBtn.setAttribute("data-kt-indicator", "on");
        submitBtn.disabled = true;

        $.ajax({
            url: "{{ route('doctors.store') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(res) {
                Swal.fire({
                    icon: "success",
                    title: "User Created!",
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                });

                form.reset();
                $("#kt_modal_add_user").modal("hide");

                userTable.ajax.reload(null, false);
            },

            error: function(xhr) {
                // VALIDATION ERROR (422)
                if (xhr.status === 422) {
                    let messages = Object.values(xhr.responseJSON.errors)
                        .map(msg => msg[0])
                        .join("<br>");

                    Swal.fire({
                        icon: "error",
                        title: "Validation Error",
                        html: messages
                    });

                    return;
                }

                Swal.fire({
                    icon: "error",
                    title: "Server Error",
                    text: "Something went wrong."
                });
            },

            complete: function() {
                submitBtn.removeAttribute("data-kt-indicator");
                submitBtn.disabled = false;
            }
        });
    });
});
</script>
@endpush
