<script>var hostUrl = "assets/";</script>
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="assets/plugins/global/plugins.bundle.js"></script>
<script src="assets/js/scripts.bundle.js"></script>
<!--end::Global Javascript Bundle-->
<!--begin::Vendors Javascript(used for this page only)-->
<script src="assets/plugins/custom/fslightbox/fslightbox.bundle.js"></script>
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
<script src="assets/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
<!--end::Vendors Javascript-->
<!--begin::Custom Javascript(used for this page only)-->
<script src="assets/js/widgets.bundle.js"></script>
<script src="assets/js/custom/widgets.js"></script>
<script src="assets/js/custom/apps/chat/chat.js"></script>
<script src="assets/js/custom/utilities/modals/upgrade-plan.js"></script>
<script src="assets/js/custom/utilities/modals/create-campaign.js"></script>
<script src="assets/js/custom/utilities/modals/create-app.js"></script>
<!-- <script src="assets/js/custom/authentication/sign-up/general.js" ></script> -->
<script src="assets/js/custom/utilities/modals/users-search.js"></script>
<script src="assets/js/custom/authentication/sign-in/i18n.js"></script>
<script src="assets/js/custom/utilities/modals/new-target.js"></script>
<!-- <script src="assets/js/custom/apps/user-management/users/list/table.js"></script> -->
{{-- <script src="assets/js/custom/apps/user-management/users/list/export-users.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/list/add.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/view.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/update-details.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/add-schedule.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/add-task.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/update-email.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/update-password.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/update-role.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/add-auth-app.js"></script> --}}
{{-- <script src="assets/js/custom/apps/user-management/users/view/add-one-time-password.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{--<script src="assets/js/custom/apps/calendar/calendar.js"></script>--}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}",
    confirmButtonColor: '#3085d6'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops!',
    text: "{{ session('error') }}",
    confirmButtonColor: '#d33'
});
</script>
<script>
$(document).ready(function () {
    $('.select2').select2({
        placeholder: "Select Specialization",
        allowClear: true,
        width: '100%'
    });
});


</script>
@endif