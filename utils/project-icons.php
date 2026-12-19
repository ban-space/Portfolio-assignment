<?php
function getProjectIcon($type)
{
    switch ($type) {
        case "website":
            return '<svg class="project-icon--outline" viewBox="0 0 24 24" >
                <circle cx="12" cy="12" r="9" />
                <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
            </svg>';

        case "playstore":
            return '<svg viewBox="0 0 24 24" >
                <path d="M3.5 2.6 13 12 3.5 21.4c-.3-.3-.5-.7-.5-1.2V3.8c0-.5.2-.9.5-1.2Z" />
                <path d="m3.5 2.6 12.2 6.6L13 12 3.5 2.6Z" />
                <path d="M3.5 21.4 13 12l2.7 2.8-12.2 6.6Z" />
                <path d="m15.7 9.2 4.8 2.6c1 .5 1 1.3 0 1.8l-4.8 2.6L13 12l2.7-2.8Z" />
            </svg>';

        case "library":
            return '<svg class="project-icon--outline" viewBox="0 0 24 24" >
                <path d="m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3Z" />
                <path d="m3 7.5 9 4.7 9-4.7M12 12.2V21" />
            </svg>';

        default:
            return "";
    }
}
