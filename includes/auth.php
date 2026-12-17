<?php
function registerUser($conn, $username, $password, $name, $phone, $email, $ref) {
    if (strlen($password) < 6) return "Password must be at least 6 characters";
    
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $vip = 'VIP' . rand(1000, 9999);
    $code = substr(md5(uniqid()), 0, 8);

    $stmt = $conn->prepare("INSERT INTO users (username,password,full_name,phone,email,vip_no,referral_code,referred_by) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss", $username, $hash, $name, $phone, $email, $vip, $code, $ref);
    
    if ($stmt->execute()) return ['success' => true, 'msg' => "ተመዝግቧል! VIP ቁጥርዎ: $vip"];
    return "ስህተት፦ ስም ወይም ኢሜይል ቀድሞ ተይዟል";
}

function loginUser($conn, $user, $pass) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $user, $user);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        return ['success' => true];
    }
    return "Username or password is incorrect";
}
?>