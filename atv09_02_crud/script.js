function loadUsers() {
   $.post('acao.php', { action: 'consultar' }, function(data) {
      $('#userTable tbody').html(data);
   });
}

function openModal(nome = '', email = '') {
   $('#userModalLabel').text(nome ? 'Editar Usuário' : 'Novo Usuário');
   $('#nome').val(nome);
   $('#email').val(email);
   $('#editNome').val(nome);
}

$('#userForm').submit(function(e){
   e.preventDefault();
   let nome = $('#nome').val();
   let email = $('#email').val();
   let editNome = $('#editNome').val();
   let action = editNome ? 'alterar' : 'inserir';
   $.post('acao.php', { action, nome, email, editNome }, function(resp){
      $('#msg').html(resp);
      $('#userModal').modal('hide');
      loadUsers();
   });
});

function editUser(nome, email) {
   openModal(nome, email);
   var modal = new bootstrap.Modal(document.getElementById('userModal'));
   modal.show();
}

function deleteUser(nome) {
   if(confirm('Deseja realmente excluir este usuário?')) {
      $.post('acao.php', { action: 'excluir', nome }, function(resp){
            $('#msg').html(resp);
            loadUsers();
      });
   }
}

$(document).ready(function(){
   loadUsers();
});