@extends('layouts.management-master')

@section('title')
Access control
@endsection

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background: #f1f5f9;
        font-family: 'Segoe UI', sans-serif;
    }

    .permission-container {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .title {
        color: #0f172a;
        margin-bottom: 25px;
        font-size: 28px;
        font-weight: 600;
    }

    .filters {
        display: flex;
        gap: 20px;
        align-items: end;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .role-box {
        width: 220px;
    }

    .designation-box {
        width: 320px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #334155;
    }

    .filter-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: white;
        font-size: 14px;
    }

    .permission-table {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
        border-radius: 12px;
    }

    .permission-table thead {
        background: #0f172a;
        color: white;
    }

    .permission-table th {
        padding: 15px;
        text-align: center;
    }

    .permission-table td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
    }

    .permission-table tbody tr:hover {
        background: #f8fafc;
    }

    .permission-table td:first-child {
        text-align: left;
        font-weight: 600;
        color: #334155;
    }

    .check-all-box {
        margin-top: 20px;
        margin-bottom: 25px;
        padding: 15px;
        background: #eff6ff;
        border-radius: 10px;
        border: 1px solid #bfdbfe;
    }

    input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .table-wrapper {
        max-height: 350px;
        overflow-y: scroll;
        overflow-x: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .success-box {
        background: #dcfce7;
        color: #166534;
        border-left: 5px solid #22c55e;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .header-card {
        background: #0f172a;
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .header-card h2 {
        margin: 0;
    }

    .header-card p {
        margin-top: 8px;
        opacity: .8;
    }

    .button-group {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .cancel-btn {
        background: #dc2626;
        color: white;
        border: none;
        padding: 14px 30px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: .3s;
    }

    .cancel-btn:hover {
        background: #b91c1c;
    }

    .save-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 14px 30px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: .3s;
    }

    .save-btn:hover {
        background: #1d4ed8;
    }

    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #22c55e;
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, .2);
        z-index: 9999;
        font-weight: 600;
        animation: slideIn .4s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .toast-hide {
        animation: slideOut .4s ease forwards;
    }

    @keyframes slideOut {
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
</style>

@section('content')

@if(session('success'))
<div data-toast class="toast">
    ✅ {{ session('success') }}
</div>
@endif

@if(session('error'))
<div data-toast class="toast" style="background:#dc2626;">
    {{ session('error') }}
</div>
@endif

<div class="permission-container">

    <div class="header-card">

        <h2>
            🔐 Role Permission Management
        </h2>

        <p>
            Configure access rights for staff, students and management.
        </p>

    </div>


    <div class="filters">

        <form method="GET" action="/permissions" id="permissionFilterForm" autocomplete="off" style="display:flex; gap:20px; align-items:end; flex-wrap:wrap;">

            <div class="filter-group">
                <label>Role Type</label>

                <select name="role" id="roleSelect" autocomplete="off">

                    <option value="">
                        Please select
                    </option>

                    <option value="management" @selected(($role ?? '' )==='management' )>
                        Management
                    </option>

                    <option value="staff" @selected(($role ?? '' )==='staff' )>
                        Staff
                    </option>

                    <option value="student" @selected(($role ?? '' )==='student' )>
                        Student
                    </option>

                </select>
            </div>

            <div class="filter-group"
                id="designationBox">

                <label>Designation</label>

                <select name="designation_id" id="designationSelect" autocomplete="off" onchange="this.form.submit()">

                    <option value="">
                        Select Designation
                    </option>

                    @foreach($designations as $designation)

                    <option value="{{ $designation->id }}" @selected((string)($designationId ?? '' )===(string)$designation->id)>
                        {{ $designation->designation_name }}
                    </option>

                    @endforeach

                </select>

            </div>

            <div class="filter-group"
                id="managementRoleBox"
                style="display:none;">

                <label>Management Role</label>

                <select name="management_role" id="managementRoleSelect" autocomplete="off" onchange="this.form.submit()">

                    <option value="">
                        Select Management Role
                    </option>

                    @foreach($managementRoles as $managementRoleItem)

                    @if($managementRoleItem->name != 'sub_admin')

                    <option
                        value="{{ strtolower(str_replace('-', '_', $managementRoleItem->name)) }}"
                        @selected(($managementRole ?? '') === strtolower(str_replace('-', '_',$managementRoleItem->name)))>

                        {{ ucfirst(str_replace('_',' ', $managementRoleItem->name)) }}

                    </option>

                    @endif

                    @endforeach

                </select>

            </div>

        </form>

    </div>

    <form method="POST" action="/permissions/save" id="permissionSaveForm" autocomplete="off">

        @csrf

        <input type="hidden" name="role" id="saveRole" value="{{ $role }}">
        <input type="hidden" name="designation_id" id="saveDesignationId" value="{{ $designationId }}">
        <input type="hidden" name="management_role" id="saveManagementRole" value="{{ $managementRole }}">

        <div class="filter-group">

            <label>Allow Login</label>

            <div>

                <input type="radio"
                    name="allow_login"
                    value="1"
                    checked>

                Yes

                <input type="radio"
                    name="allow_login"
                    value="0">

                No

            </div>

        </div>

        <div class="check-all-box">

            <input type="checkbox"
                id="checkAll">

            <label for="checkAll">
                Check All Permissions
            </label>

        </div>

        <div class="table-wrapper">
            <table class="permission-table">

                <thead>

                    <tr>

                        <th>Module</th>

                        <th>Read</th>

                        <th>Write</th>

                        <th>Update</th>

                        <th>Delete</th>

                    </tr>

                </thead>

                <tbody id="permissionTableBody">
                </tbody>

            </table>
        </div>

        <div class="button-group">

            <button
                type="reset"
                class="cancel-btn">

                Cancel

            </button>

            <button
                type="submit"
                class="save-btn">

                Update Permissions

            </button>

        </div>

    </form>
</div>

<script>
    const moduleGroups = @json($moduleGroups);
    const selectedPermissions = @json($selectedPermissions);

    const moduleTables = {
        management: renderModuleRows(moduleGroups.management || []),
        staff: renderModuleRows(moduleGroups.staff || []),
        student: renderModuleRows(moduleGroups.student || []),
    };

    function renderModuleRows(modules) {

        return modules.map(function(module) {


            const permission = selectedPermissions[String(module.id)] || {};

            const read = permission.read == 1 ? 'checked' : '';
            const write = permission.write == 1 ? 'checked' : '';
            const update = permission.update == 1 ? 'checked' : '';
            const deletePermission = permission.delete == 1 ? 'checked' : '';



            if (module.name === 'Dashboard') {
                return `
<tr>
<td>${module.name}</td>

<td colspan="4">

<input type="hidden"
name="permission[${module.id}][read]"
value="1">

<input type="hidden"
name="permission[${module.id}][write]"
value="1">

<input type="hidden"
name="permission[${module.id}][update]"
value="1">

<input type="hidden"
name="permission[${module.id}][delete]"
value="1">

Full access

</td>

</tr>
`;
            }



            return `

<tr>

<td>${module.name}</td>


<td>

<input type="hidden"
name="permission[${module.id}][read]"
value="0">

<input type="checkbox"
class="permission-checkbox read-permission"
data-module="${module.id}"
name="permission[${module.id}][read]"
value="1"
${read}>

</td>



<td>

<input type="hidden"
name="permission[${module.id}][write]"
value="0">


<input type="checkbox"
class="permission-checkbox write-permission"
data-module="${module.id}"
name="permission[${module.id}][write]"
value="1"
${write}>

</td>




<td>

<input type="hidden"
name="permission[${module.id}][update]"
value="0">


<input type="checkbox"
class="permission-checkbox update-permission"
data-module="${module.id}"
name="permission[${module.id}][update]"
value="1"
${update}>

</td>



<td>

<input type="hidden"
name="permission[${module.id}][delete]"
value="0">


<input type="checkbox"
class="permission-checkbox delete-permission"
data-module="${module.id}"
name="permission[${module.id}][delete]"
value="1"
${deletePermission}>

</td>


</tr>

`;

        }).join('');

    }

    function bindPermissionEvents() {
        document.querySelectorAll('.read-permission').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                syncModulePermissions(this.dataset.module);
            });
        });

        document.querySelectorAll('.write-permission, .update-permission, .delete-permission').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const moduleId = this.dataset.module;
                const readCheckbox = document.querySelector(`.read-permission[data-module="${moduleId}"]`);

                if (this.checked && readCheckbox) {
                    readCheckbox.checked = true;
                }

                syncModulePermissions(moduleId);
            });
        });
    }

    function renderSelectedRoleModules() {
        const role = document.getElementById('roleSelect').value;
        const body = document.getElementById('permissionTableBody');
        const checkAll = document.getElementById('checkAll');

        body.innerHTML = moduleTables[role] || '';
        if (checkAll) {
            checkAll.checked = false;
        }

        bindPermissionEvents();
    }

    document.getElementById('checkAll')
        .addEventListener('change', function() {

            let checkboxes =
                document.querySelectorAll(
                    '.permission-checkbox:not([disabled])'
                );

            checkboxes.forEach(function(cb) {

                cb.checked =
                    document.getElementById('checkAll').checked;

            });

        });

    function syncModulePermissions(moduleId) {
        const readCheckbox = document.querySelector(`.read-permission[data-module="${moduleId}"]`);
        const writeCheckbox = document.querySelector(`.write-permission[data-module="${moduleId}"]`);
        const updateCheckbox = document.querySelector(`.update-permission[data-module="${moduleId}"]`);
        const deleteCheckbox = document.querySelector(`.delete-permission[data-module="${moduleId}"]`);

        if (!readCheckbox || !writeCheckbox || !updateCheckbox || !deleteCheckbox) {
            return;
        }

        const isReadChecked = readCheckbox.checked;

        if (!isReadChecked) {
            writeCheckbox.checked = false;
            updateCheckbox.checked = false;
            deleteCheckbox.checked = false;
            return;
        }

        if (writeCheckbox.checked || updateCheckbox.checked || deleteCheckbox.checked) {
            readCheckbox.checked = true;
        }
    }

    const roleSelect = document.getElementById('roleSelect');
    const designationBox = document.getElementById('designationBox');
    const managementRoleBox = document.getElementById('managementRoleBox');
    const designationSelect = document.getElementById('designationSelect');
    const managementRoleSelect = document.getElementById('managementRoleSelect');
    const permissionFilterForm = document.getElementById('permissionFilterForm');
    const permissionSaveForm = document.getElementById('permissionSaveForm');
    const saveRole = document.getElementById('saveRole');
    const saveDesignationId = document.getElementById('saveDesignationId');
    const saveManagementRole = document.getElementById('saveManagementRole');
    const urlParams = new URLSearchParams(window.location.search);

    function refreshRoleView() {
        const role = roleSelect.value;
        designationBox.style.display = role === 'staff' ? 'block' : 'none';
        managementRoleBox.style.display = role === 'management' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', function() {
        refreshRoleView();
        renderSelectedRoleModules();

        if (roleSelect.value === 'student') {
            permissionFilterForm.submit();
        }
    });

    designationSelect.addEventListener('change', function() {
        permissionFilterForm.submit();
    });

    managementRoleSelect.addEventListener('change', function() {
        permissionFilterForm.submit();
    });

    refreshRoleView();
    renderSelectedRoleModules();

    if (!urlParams.has('role')) {
        roleSelect.value = '';
        designationSelect.value = '';
        managementRoleSelect.value = '';
        refreshRoleView();
        renderSelectedRoleModules();
    }

    permissionSaveForm.addEventListener('submit', function() {
        saveRole.value = roleSelect.value;
        saveDesignationId.value = designationSelect.value;
        saveManagementRole.value = managementRoleSelect.value;
    });

    //TOAST
    document.querySelectorAll('[data-toast]').forEach(function(toast) {
        setTimeout(() => {

            toast.classList.add('toast-hide');

            setTimeout(() => {

                toast.remove();

            }, 400);

        }, 3000);
    });
</script>

@endsection