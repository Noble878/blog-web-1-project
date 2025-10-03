

// dashboard page sidebar on mobile devices

const sidebar = document.querySelector('aside');
const showSidebarBtn = document.querySelector('#show_sidebar_btn');
const hideSidebarBtn = document.querySelector('#hide_sidebar_btn');


// shows sidebar on mobile screens
const showSidebar=()=>{

    sidebar.style.left='0'
    showSidebarBtn.style.display = 'none'
    hideSidebarBtn.style.display = 'inline-block'
}

// hides sidebar on mobile screens
const hideSidebar =()=>{

sidebar.style.left = '-100%'
    showSidebarBtn.style.display = 'inine-block'
    hideSidebarBtn.style.display = 'none'

}


showSidebarBtn.addEventListner('click', showSidebar);

hideSidebarBtn.addEventListener('click', hideSidebar);


const navItems = document.querySelector('.nav_items');
const openNavBtn = document.querySelector('#open_nav_btn');
const closeNavBtn = document.querySelector('#close_nav_btn');

//opens nav dropdown
const openNav = () => {

navItems.style.display = 'flex';
openNavBtn.style.display = 'none';
closeNavBtn.style.display = 'inline-block';


}


openNavBtn.addEventListener('click', openNav);


//closes nav dropdown
const closeNav = () => {

navItems.style.display = 'none';
openNavBtn.style.display = 'inline-block';
closeNavBtn.style.display = 'none';




}
closeNavBtn.addEventListener('click', closeNav);

