@extends('layouts.management-master')
@section('title', 'Management Roles')
@section('content')

<style>
    .role-container {
        max-width: 900px;
        margin: 25px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .add-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
    }

    thead {
        background: #0f172a;
        color: #fff;
    }

    .action-group {
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .edit-btn {
        background: #f59e0b;
        color: #fff;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .delete-btn {
        background: #dc2626;
        color: #fff;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .6);
        z-index: 9999;
    }

    .modal-box {
        width: 500px;
        background: #fff;
        border-radius: 15px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 25px;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .close-btn {
        font-size: 30px;
        cursor: pointer;
    }

    .modal-body input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }

    .modal-footer {
        margin-top: 20px;
        text-align: right;
    }

    .save-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
    }

    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 260px;
        z-index: 99999;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.18);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .toast[data-toast] {
        display: block;
    }

    .toast-hide {
        opacity: 0;
        transform: translateX(120%);
    }
</style>

<div class="role-container">
    <div class="header-row">
        <h2 style="margin:0;">Management Roles</h2>
        <button type="button" class="add-btn" onclick="openAddModal()">+ Add Role</button>
    </div>

    @if(session('success'))
        <div data-toast class="toast" style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;">{{ session('success') }}</div>
    @endif

    @if(session('update'))
        <div data-toast class="toast" style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;">{{ session('update') }}</div>
    @endif

    @if(session('delete'))
        <div data-toast class="toast" style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;">{{ session('delete') }}</div>
    @endif

    @if(session('error'))
        <div data-toast class="toast" style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;">{{ session('error') }}</div>
    @endif

    <table style="width:100%;border-collapse:collapse;">
        <thead style="background:#0f172a;color:#fff;">
            <tr>
                <th style="padding:12px;">SI.NO</th>
                <th style="padding:12px;">Name</th>
                <th style="padding:12px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($managementRoles as $role)
                <tr>
                    <td style="padding:12px;text-align:center;">{{ $loop->iteration }}</td>
                    <td style="padding:12px;text-align:center;">{{ $role->name }}</td>
                    <td style="padding:12px;text-align:center;">
                        <div class="action-group">
                            <button type="button"
                                    class="edit-btn"
                                    data-role-id="{{ $role->id }}"
                                    data-role-name="{{ e($role->name) }}">
                                Edit
                            </button>
                            <form action="/management-roles/{{ $role->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div id="addModal" class="modal">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Add Management Role</h3>
                <span class="close-btn" onclick="closeAddModal()">&times;</span>
            </div>
            <form method="POST" action="/management-roles">
                @csrf
                <div class="modal-body">
                    <label>Role Name</label>
                    <input type="text" name="name" placeholder="Enter role name">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="save-btn">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Edit Management Role</h3>
                <span class="close-btn" onclick="closeEditModal()">&times;</span>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label>Role Name</label>
                    <input type="text" name="name" id="editRoleName" placeholder="Enter role name">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="save-btn">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function openAddModal() {
        document.getElementById('addModal').style.display = 'block';
    }

    function closeAddModal() {
        document.getElementById('addModal').style.display = 'none';
    }

    function openEditModal(id, name) {
        document.getElementById('editForm').action = '/management-roles/' + id;
        document.getElementById('editRoleName').value = name;
        document.getElementById('editModal').style.display = 'block';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    document.querySelectorAll('.edit-btn[data-role-id]').forEach(function(button) {
        button.addEventListener('click', function() {
            openEditModal(this.dataset.roleId, this.dataset.roleName);
        });
    });

    window.onclick = function(event) {
        const addModal = document.getElementById('addModal');
        const editModal = document.getElementById('editModal');

        if (event.target === addModal) {
            addModal.style.display = 'none';
        }

        if (event.target === editModal) {
            editModal.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-toast]').forEach(function(toast) {
            setTimeout(function() {
                toast.classList.add('toast-hide');
                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 3000);
        });
    });
</script>
@endsection
