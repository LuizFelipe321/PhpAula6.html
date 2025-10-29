 if(mysqli_num_rows($result) > 0){
 echo "E-mail já cadasttrado.";
}
else{
 $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
$sql = "INSERT INTO cadastro (nome,sobrenome, telefone,data_nacimento, email, senha
VALUES ('#nome',' $sobrenome','$telefone','$data_nascimento','$email','$hash_senha') ";
mysqli_query ($conn,$sql);
echo ' Cadastro realiszado com sucesso! <a href="login.html">Login</a>';
}
catch (mysqli_sql_exception $e) {
  echo "Erro ao processar o cadastro.".$e->getMessage();
 
 }finaliiy{
  mysqli_close($conn);

 }
 else{
  echo"Campos não encontrados no formulario!;
 }
 