(function() {
    function update_visibility() {
        const select_element = document.querySelector('select[name="type_val"]');
        const selected_value = select_element.value;

        const all_inputs = document.querySelectorAll('input');
        all_inputs.forEach(input => {
            input.style.display = 'none';
            const parent = input.closest('p');
            if (parent) parent.style.display = 'none';
        });

        const visible_inputs = document.querySelectorAll(`input[name*="${selected_value}"]`);
        visible_inputs.forEach(input => {
            input.style.display = '';
            const parent = input.closest('p');
            if (parent) parent.style.display = '';
        });
    }

    const type_select = document.querySelector('select[name="type_val"]');
    if (type_select) {
        type_select.addEventListener('change', update_visibility);
        update_visibility();
    }
})();
