/*!
 * Lemonade Upload Demo Texts
 *
 * Obsahuje ceske a anglicke texty ukazky nahravani
 */

export const cs = {
    chunks: "Hotové části: ",
    of: " z ",
    start: "Spustit přenos",
    lastSize: "Limit jedné části je 2 MiB. Poslední část má ",
    restart: "Spustit znovu",
    complete:
        "Přenos dokončen. Velikost souhlasí, soubor může projít běžnou validací.",
    resume: "Pokračovat",
    interrupted: "Přenos přerušen. Část č. ",
    resend: " se nedokončila. Po obnovení se odešle znovu.",
    resuming: "Přenos pokračuje od ",
    stored: " MiB. Dokončené části zůstaly uložené.",
    sending: "Probíhá přenos. Tmavě modré části už server v simulaci potvrdil.",
    pause: "Přerušit přenos",
};

export const en = {
    chunks: "Chunks received: ",
    of: " of ",
    start: "Start upload",
    lastSize: "Chunks are limited to 2 MiB. The last chunk is ",
    restart: "Start again",
    complete:
        "Upload complete. The size matches and the file is ready for validation.",
    resume: "Resume",
    interrupted: "Upload paused. Chunk ",
    resend: " was interrupted and will be sent again when you resume.",
    resuming: "Resuming at ",
    stored: " MiB. Completed chunks are still on the server.",
    sending:
        "Uploading. Dark blue shows the chunks acknowledged by the simulated server.",
    pause: "Pause upload",
};
