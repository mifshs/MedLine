@props(['disabled' => false])

<input type="text"
    x-data
    x-mask="+7(999) 999-99-99"
    type="tel"
    placeholder="+7(999) 999-99-99"
    @disabled($disabled)
>