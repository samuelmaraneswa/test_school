export function handleImagePreview(){
  // document.querySelectorAll('[data-image-input]').forEach(input => {
  //   const wrapper = input.closest('[image-wrapper]')
  //   const preview = wrapper?.querySelector('[data-image-preview]')

  //   if(!preview) return

  //   input.addEventListener('change', () => {
  //     const file = input.files[0]
  //     console.log(file)
  //     if(!file) return

  //     preview.src = URL.createObjectURL(file)
  //   })
  // })

  // ------------- delegation benar ------------
  document.addEventListener('change', (e) => {
    const input = e.target.closest('[data-image-input]');
    if (!input) return;

    const wrapper = input.closest('[image-wrapper]');
    if (!wrapper) return;

    const preview = wrapper.querySelector('[data-image-preview]');
    const file = input.files[0];

    if (!preview || !file) return;

    preview.src = URL.createObjectURL(file);
  })

  // ------------- delegation salah ------------
  // document.addEventListener('click', (e) => {
  //   const input = e.target.closest('[data-image-input]')
  //   if(!input) return

  //   const wrapper = input.closest('[image-wrapper]')
  //   if(!wrapper) return

  //   const preview = wrapper?.querySelector('[data-image-preview]')
    
  //   input.addEventListener('change', () => {
  //     const file = input.files[0]
  //     if(!file) return

  //     preview.src = URL.createObjectURL(file)
  //   })
  // })
}