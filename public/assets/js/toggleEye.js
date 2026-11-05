export function toggleEye(){
  const eyes = document.querySelectorAll('[data-action="toggle-eye"]')
  eyes.forEach(eye => {
    eye.addEventListener('click', () => {
      const wrapper = eye.closest(".relative")
      const input = wrapper.querySelector('input')
      const icon = eye.querySelector('i')

      // input.type = input.type === 'password' ? 'text' : 'password'

      // icon.classList.toggle('fa-eye')
      // icon.classList.toggle('fa-eye-slash')

      if (input.type === 'password') {
        input.type = 'text'
        icon.classList.replace('fa-eye-slash', 'fa-eye')
      } else {
        input.type = 'password'
        icon.classList.replace('fa-eye', 'fa-eye-slash')
      }
    })
  })

  // document.addEventListener('click', (e) => {
  //   const eye = e.target.closest('[data-action="toggle-eye"]')
  //   if(!eye) return

  //   const wrapper = eye.closest('.relative')
  //   const input = wrapper.querySelector('input')
  //   const icon = eye.querySelector('i')

  //   input.type = input.type === "password" ? 'text' : 'password'

  //   icon.classList.toggle('fa-eye')
  //   icon.classList.toggle('fa-eye-slash')
  // })
}