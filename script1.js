// Example JS for booking.html
const urlParams = new URLSearchParams(window.location.search);
const packageName = urlParams.get('package');
if (packageName) {
    document.querySelector('textarea[name="services"]').value = packageName;
}
