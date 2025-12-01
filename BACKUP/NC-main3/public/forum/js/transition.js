function startTransition(targetPage) {
    const loginPage = document.querySelector('.login-page');
    loginPage.classList.add('fade-out');
    setTimeout(() => {
        window.location.href = targetPage;
    }, 500); // 500ms é a duração da sua animação no CSS
}