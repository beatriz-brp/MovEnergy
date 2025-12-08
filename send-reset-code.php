<?php
session_start();

$email = $_POST["email"];

// Validar formato do email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido");
}

// Gera um código aleatório de 6 dígitos
$codigo = sprintf("%06d", mt_rand(0, 999999));

// Cria um hash do código
$codigo_hash = hash("sha256", $codigo);

// Define tempo de expiração (30 minutos)
$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

// ===== CONECTAR COM SEU BANCO DE DADOS =====
$mysqli = require __DIR__ . "/database.php";

// ===== VERIFICAR SE O EMAIL EXISTE =====
$sql_check = "SELECT * FROM cliente WHERE mail_cli = ?";
$stmt_check = $mysqli->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$result = $stmt_check->get_result();
$user = $result->fetch_assoc();

// Se o email não existir no banco
if ($user === null) {
    die("E-mail não encontrado no sistema");
}

// ===== ATUALIZAR BANCO COM O CÓDIGO =====
$sql = "UPDATE cliente
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE mail_cli = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("sss", $codigo_hash, $expiry, $email);
$stmt->execute();

// ===== ENVIAR EMAIL COM O CÓDIGO =====
if ($mysqli->affected_rows >= 0) {

    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@seusite.com");
    $mail->addAddress($email);
    $mail->Subject = "Código de Recuperação de Senha";
    $mail->isHTML(true);

    // ===== CORPO DO E-MAIL ESTILIZADO =====
    $mail->Body = "
    <table width='100%' cellpadding='0' cellspacing='0' style='background: #0d0d0d; padding: 40px 0; font-family: Poppins, sans-serif; color: #f2f0ef; text-align: center;'>
      <tr>
        <td>
          <table cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px; margin: 0 auto; background: linear-gradient(135deg, #121212 0%, #1a1a1a 100%); border-radius: 15px; border: 1px solid rgba(138, 43, 226, 0.3); box-shadow: 0 10px 25px rgba(0,0,0,0.4); padding: 40px 30px;'>
            <tr>
              <td style='text-align: center;'>
                <h2 style='font-size: 26px; font-weight: 700; background: linear-gradient(135deg, #f2f0ef, #8a2be2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 15px;'>Recuperação de Senha</h2>
                <p style='color: rgba(242,240,239,0.8); font-size: 15px; margin-bottom: 25px;'>Você solicitou a recuperação de senha.</p>
                <p style='color: #f2f0ef; font-size: 16px; margin-bottom: 10px;'>Seu código de verificação é:</p>
                <div style='display:inline-block; background: rgba(138,43,226,0.1); border: 1px solid rgba(138,43,226,0.3); padding: 15px 30px; border-radius: 10px;'>
                  <span style='color: #8a2be2; font-size: 36px; font-weight: 700; letter-spacing: 6px;'>$codigo</span>
                </div>
                <p style='margin-top: 25px; font-size: 14px; color: rgba(242,240,239,0.7);'>Este código expira em <strong style='color:#8a2be2;'>30 minutos</strong>.</p>
                <p style='margin-top: 20px; font-size: 13px; color: rgba(242,240,239,0.5);'>Se você não solicitou esta recuperação, ignore este e-mail.</p>
                <hr style='margin: 35px 0; border: none; border-top: 1px solid rgba(138,43,226,0.2);'>
                <p style='font-size: 12px; color: rgba(242,240,239,0.4);'>© ".date("Y")." MovEnergy. Todos os direitos reservados.</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    ";

    try {
        $mail->send();

        // Salvar email na sessão para usar na próxima página
        $_SESSION['reset_email'] = $email;

        // Redirecionar para página de validação do código
        header("Location: verify-code.html");
        exit;

    } catch (Exception $e) {
        echo "Erro ao enviar e-mail: {$mail->ErrorInfo}";
    }

} else {
    echo "Erro ao processar solicitação";
}
?>