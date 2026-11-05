export function initToggleMenuAndSubMenu(){
  document.addEventListener('click', (e) => {
    const toggleBtnMenu = e.target.closest('[data-action="toggle-menu"]')
    if(toggleBtnMenu){
      const menuWrapper = toggleBtnMenu.closest('[data-menu-wrapper]')
      if(!menuWrapper) return 

      const menu = menuWrapper.querySelector('[data-menu]')
      if(!menu) return

      menu.classList.toggle('hidden')
      return
    }

    const toggleSubMenu = e.target.closest('[data-action="toggle-submenu"]')
    if(toggleSubMenu){
      const subMenuWrapper = toggleSubMenu.closest('[data-submenu-wrapper]')
      if(!subMenuWrapper) return

      const subMenu = subMenuWrapper.querySelector('[data-submenu]')
      if(!subMenu) return

      subMenu.classList.toggle('hidden')

      const icon = toggleSubMenu.querySelector('i')
      if(icon){ 
        icon.classList.toggle('fa-chevron-down')
        icon.classList.toggle('fa-chevron-up')
      }

      return
    }

    const inside = e.target.closest('[data-menu-wrapper]')
    if(!inside){
      document.querySelectorAll('[data-menu]').forEach(menu => {
        menu.classList.add('hidden')
      })
    }
  })

}