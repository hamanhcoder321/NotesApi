<!DOCTYPE html>
<html>

<head>
    <title>Notes UI</title>
    <link rel="stylesheet" href="Note.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="header">
        <h2>Danh sách ghi chú</h2>
        <button class="btn-add" onclick="showAddForm()">Thêm ghi chú</button>
    </div>

        <!-- thêm not -->
    <div id="add-form" class="add-form hidden">
        <h3>Thêm ghi chú</h3>

        <label>Tiêu đề:</label>
        <input type="text" id="title">

        <label>Nội dung:</label>
        <input type="text" id="content">

        <button class="btn-save" onclick="addNote()">Lưu</button>
        <button class="btn-cancel" onclick="hideAddForm()">Hủy</button>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody id="notes-table-body">
            <!-- dữ liwu sẽ được gọi ở day -->
        </tbody>
    </table>

</div>


<script>
    // danh sách note
    function loadNotes() {
        fetch('/api/notes')
            .then(res => res.json())
            .then(result => {
                let tbody = document.getElementById('notes-table-body');
                tbody.innerHTML = "";

                result.data.forEach(note => {
                    tbody.innerHTML += `
                <tr>
                    <td>${note.id}</td>
                    <td>${note.title}</td>
                    <td>${note.content ?? ''}</td>
                    <td>
                        <button class="btn-view"><i class="fa-solid fa-eye"></i></button>
                        <button class="btn-edit"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn-delete"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
            `;
                });
            });
    }

    // hiển form thêm
    function showAddForm() {
        document.getElementById('add-form').classList.remove('hidden');
    }

    // ẩn fom
    function hideAddForm() {
        document.getElementById('add-form').classList.add('hidden');
    }

    // them 
    function addNote() {
        fetch('/api/notes', {
            method: 'POST',
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                title: document.getElementById('title').value,
                content: document.getElementById('content').value
            })
        })
            .then(res => res.json())
            .then(result => {
                alert("Đã thêm ghi chú!");
                hideAddForm();
                loadNotes();
            });
    }

    // load khi mở giao diện
    loadNotes();
</script>

</body>

</html>