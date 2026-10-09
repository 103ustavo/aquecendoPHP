<form method='post' id='formLogin'>
    <div class='text-white'>
        <h1 class='h3 mb-3 fw-normal'>Log-in</h1>
        <div class='form-group mb-3'>
            <label class='form-label' for='loginEmail'>Email address</label>
            <input type='email' class='form-control' name='email' id='loginEmail' placeholder='Enter your email'>
        </div>
        <div class='form-group mb-3'>
            <label class='form-label' for='loginPassword'>Password</label>
            <input type='password' class='form-control' name='password' id='loginPassword' placeholder='Enter your password' onchange='checkFormInputs(loginInputs)'>
        </div>
        <span id='message' class='pb-3' style='display:none;'></span>
        <button type='button' class='btn btn-primary w-100' name='login_button' value='submitted' onclick='submitForm("login")'>Submit</button>
    </div>
</form>