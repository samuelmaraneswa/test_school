document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector('[data-form-login]')
  const btnLogin = document.getElementById('btnLogin')
  const username = document.querySelector('[data-login-username]')
  const password = document.querySelector('[data-login-password]')
  const textError = document.querySelector('[data-login-error]')

  if(!form || !btnLogin || !username || !password) return;

  function clearValidation(){
    document.querySelectorAll('[data-error-field]').forEach(el => {
      el.textContent = ''
    })
  }

  function toggleBtnLogin(isClicked){
    if(isClicked){
      btnLogin.disabled = true;
      btnLogin.textContent = "Loading..."
      btnLogin.style.cursor = "not-allowed"
    }else{
      btnLogin.disabled = false;
      btnLogin.textContent = "Login"
      btnLogin.style.cursor = "pointer"
    }
  }

  function showValidation(errors){
    Object.entries(errors).forEach(([field, message]) => {
      const el = document.querySelector(`[data-error-field="${field}"]`)
      if(el){
        el.textContent = message
      }
    })

    btnLogin.disabled = false;
    btnLogin.textContent = "Login"
    btnLogin.style.cursor = "pointer"
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    toggleBtnLogin(true)

    const errors = {}

    if(!username.value.trim()){
      errors.username = "Username wajib di isi!"
    }
    
    if(!password.value.trim()){
      errors.password = "Password wajib di isi!"
    }

    clearValidation()
    textError.textContent = ''

    if(Object.keys(errors).length){
      showValidation(errors);
      return;
    }

    const formData = new FormData(form)
    // for(let [k, v] of formData.entries()){
    //   console.log(k, v)
    // }

    try{
      const res = await fetch(`${BASE_URL}/auth/login`, {
        method: "POST",
        body: formData,
      })
      
      const data = await res.json()
      
      if(data.message){
        textError.textContent = data.message

        password.value = ''
        
        toggleBtnLogin(false);
        return;
      }

      window.location.href = data.redirect

    }catch(err){
      console.error('Error:', err);
    }
  })
})