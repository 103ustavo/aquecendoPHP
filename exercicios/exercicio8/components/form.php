<?php
function form(string $type)
{
    if ($type == "login") { ?>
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
    <?php } else if ($type == "signin") { ?>
        <form method='post' id='formSignin'>
            <div class='text-white'>
                <h1 class='h3 mb-3 fw-normal'>Sign-in</h1>
                <div class='form-group mb-3'>
                    <label class='form-label' for='signinName'>Your name</label>
                    <input type='text' class='form-control' name='name' id='signinName' placeholder='Enter your name'>
                </div>
                <div class='form-group mb-3'>
                    <label class='form-label' for='signinEmail'>Email address</label>
                    <input type='email' class='form-control' name='email' id='signinEmail' placeholder='Enter your email' onchange='checkFormInputs(signinInputs)'>
                </div>
                <div class='form-group mb-3'>
                    <label class='form-label' for='signinPassword'>Enter a password</label>
                    <input type='password' class='form-control' name='password' id='signinPassword' placeholder='Enter your password'>
                </div>
                <span id='message' class='pb-3' style='display:none;'></span>
                <button type='button' class='btn btn-primary w-100' name='signin_button' value='submitted' onclick='submitForm("signin")'>Submit</button>
            </div>
        </form>
<?php }
}
