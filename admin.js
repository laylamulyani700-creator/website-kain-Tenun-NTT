// Admin Dashboard JavaScript

// Get user data for editing
function getUserData(userId) {
    // Fetch user data from server
    return fetch('get_user.php?id=' + userId)
        .then(response => response.json())
        .catch(error => {
            console.error('Error:', error);
            return null;
        });
}

// Show add user modal
function showAddUserModal() {
    document.getElementById('modalTitle').textContent = 'Tambah User';
    document.getElementById('formAction').value = 'add';
    document.getElementById('userId').value = '';
    document.getElementById('userForm').reset();
    document.getElementById('passwordHint').style.display = 'none';
    document.getElementById('modal_password').required = true;
    document.getElementById('userModal').style.display = 'block';
}

// Edit user
async function editUser(userId) {
    const user = await getUserData(userId);
    if (!user) {
        alert('Gagal memuat data user!');
        return;
    }
    
    document.getElementById('modalTitle').textContent = 'Edit User';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('userId').value = user.id;
    document.getElementById('modal_username').value = user.username;
    document.getElementById('modal_name').value = user.name;
    document.getElementById('modal_email').value = user.email;
    document.getElementById('modal_role').value = user.role;
    document.getElementById('modal_password').value = '';
    document.getElementById('passwordHint').style.display = 'block';
    document.getElementById('modal_password').required = false;
    document.getElementById('userModal').style.display = 'block';
}

// Delete user
function deleteUser(userId) {
    if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('user_id', userId);
    
    fetch('admin_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menghapus user!');
    });
}

// Close modal
function closeModal() {
    document.getElementById('userModal').style.display = 'none';
}

// Handle form submission
document.getElementById('userForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const action = formData.get('action');
    
    // If editing and password is empty, remove it from form data
    if (action === 'edit' && !formData.get('password')) {
        formData.delete('password');
    }
    
    fetch('admin_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan!');
    });
});

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('userModal');
    if (event.target === modal) {
        closeModal();
    }
}

