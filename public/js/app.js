// Ask for confirmation before submitting a form with a data-confirm attribute.
// Without JavaScript the form still submits, so nothing depends on this file.
document.addEventListener('DOMContentLoaded', function ()
{
    document.querySelectorAll('form[data-confirm]').forEach(function (form)
    {
        form.addEventListener('submit', function (event)
        {
            if (!confirm(form.dataset.confirm))
            {
                event.preventDefault();
            }
        });
    });
});