<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Management System - 67707209</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Sarabun', sans-serif; }</style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">ระบบจัดการข้อมูลสมาชิก (67707209)</h5>
                    <button class="btn btn-success btn-sm" onclick="openAddModal()">+ เพิ่มสมาชิกใหม่</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>รหัสสมาชิก</th>
                                    <th>ชื่อ-นามสกุล</th>
                                    <th>คณะ</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody id="memberList"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="memberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="memberForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">เพิ่มข้อมูลสมาชิก</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label class="form-label">รหัสนักศึกษา/บุคลากร</label>
                        <input type="text" name="member_id" id="member_id" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" id="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">คณะต้นสังกัด</label>
                        <input type="text" name="faculty" id="faculty" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    loadMembers();

    $('#memberForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#id').val();
        const action = id ? 'update' : 'create';
        
        $.ajax({
            url: `action/member_action.php?action=${action}`,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if(res === 'success') {
                    Swal.fire('สำเร็จ', 'บันทึกข้อมูลเรียบร้อยแล้ว', 'success');
                    $('#memberModal').modal('hide');
                    loadMembers();
                }
            }
        });
    });
});

function loadMembers() {
    $.get('action/member_action.php?action=read', function(data) {
        const members = JSON.parse(data);
        let rows = '';
        members.forEach(m => {
            rows += `<tr>
                <td><strong>${m.member_id}</strong></td>
                <td>${m.fullname}</td>
                <td>${m.faculty}</td>
                <td class="text-center">
                    <button class="btn btn-warning btn-sm me-1" onclick="editMember(${m.id}, '${m.member_id}', '${m.fullname}', '${m.faculty}')">แก้ไข</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteMember(${m.id})">ลบ</button>
                </td>
            </tr>`;
        });
        $('#memberList').html(rows);
    });
}

function openAddModal() {
    $('#memberForm')[0].reset();
    $('#id').val('');
    $('#modalTitle').text('เพิ่มข้อมูลสมาชิก');
    $('#memberModal').modal('show');
}

function editMember(id, mid, name, fac) {
    $('#id').val(id);
    $('#member_id').val(mid);
    $('#fullname').val(name);
    $('#faculty').val(fac);
    $('#modalTitle').text('แก้ไขข้อมูลสมาชิก');
    $('#memberModal').modal('show');
}

function deleteMember(id) {
    Swal.fire({
        title: 'ยืนยันการลบ?',
        text: "คุณจะไม่สามารถกู้คืนข้อมูลนี้ได้!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'ใช่, ลบเลย!',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('action/member_action.php?action=delete', {id: id}, function(res) {
                if(res === 'success') {
                    Swal.fire('ลบสำเร็จ!', 'ข้อมูลถูกลบแล้ว', 'success');
                    loadMembers();
                }
            });
        }
    });
}
</script>
</body>
</html>