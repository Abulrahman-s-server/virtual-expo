// Sign-in: choose a door in the hall, then walk up to it. Each door is a real
// link, so the browser's Back button and a shared address work too.
export default (who) => ({
    who,

    go(who) {
        history.pushState(null, '', who ? `?as=${who}` : location.pathname);
        this.show(who);
    },

    follow() {
        const as = new URLSearchParams(location.search).get('as');
        this.show(['teacher', 'school'].includes(as) ? as : '');
    },

    show(who) {
        const from = this.who;
        this.who = who;
        scrollTo({ top: 0, behavior: 'instant' });

        this.$nextTick(() => {
            const target = who
                // On a phone, focusing the field would throw the keyboard up at once.
                ? matchMedia('(pointer: fine)').matches && document.getElementById(`${who}_email`)
                : document.querySelector(`[data-door="${from}"]`);
            if (target) target.focus({ preventScroll: true });
        });
    },
});
