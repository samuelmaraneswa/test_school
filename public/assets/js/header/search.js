export function initHeaderSearch(){
  const mobileSearch = document.querySelector("[data-mobile-search]")
  document.addEventListener('click', (e) => {
    const toggleSeachBtn = e.target.closest('[data-action="toggle-mobile-search"]')
    if(toggleSeachBtn){

      mobileSearch.classList.remove("hidden")
    }

    const closeSearchBtn = e.target.closest('[data-action="close-mobile-search"]')
    if(closeSearchBtn){
      const mobileSearch = document.querySelector('[data-mobile-search]')
      mobileSearch.classList.add("hidden")
    }
  })
}