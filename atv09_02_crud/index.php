<?php
   session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <title>CRUD Dinâmico de Usuários</title>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
   </head>
   <body>
   <div class="container mt-5">
      <h2 class="mb-4">Cadastro de Usuários</h2>
      <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openModal()">Novo Usuário</button>
      <div id="msg"></div>
      <table class="table table-bordered" id="userTable">
         <thead>
               <tr>
                  <th>Nome</th>
                  <th>E-mail</th>
                  <th>Ações</th>
               </tr>
         </thead>
         <tbody>
               <!-- Dados via AJAX -->
         </tbody>
      </table>
   </div>

   <!-- Modal de Usuário -->
   <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
      <div class="modal-dialog">
         <form id="userForm">
            <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="userModalLabel">Novo Usuário</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
               <input type="hidden" id="editNome" name="editNome">
               <div class="mb-3">
                  <label for="nome" class="form-label">Nome:</label>
                  <input type="text" class="form-control" id="nome" name="nome" required>
               </div>
               <div class="mb-3">
                  <label for="email" class="form-label">E-mail:</label>
                  <input type="email" class="form-control" id="email" name="email" required>
               </div>
            </div>
            <div class="modal-footer">
               <button type="submit" class="btn btn-success" id="saveBtn">Salvar</button>
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
            </div>
         </form>
      </div>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   
   <script src="script.js"></script>

   </body>
</html>