document.getElementById('delete-account').addEventListener('click', function() {
    document.getElementById('confirmation-modal').style.display = 'block';
});

document.querySelector('.close').addEventListener('click', function() {
    document.getElementById('confirmation-modal').style.display = 'none';
});

document.getElementById('cancel-delete').addEventListener('click', function() {
    document.getElementById('confirmation-modal').style.display = 'none';
});

document.getElementById('confirm-delete').addEventListener('click', function() {
    // Add your delete account logic here
    alert('Account deleted');
    document.getElementById('confirmation-modal').style.display = 'none';
});