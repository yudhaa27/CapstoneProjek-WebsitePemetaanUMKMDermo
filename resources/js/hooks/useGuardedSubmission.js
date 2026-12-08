import { useRef } from 'react';

export default function useGuardedSubmission() {
    const pending = useRef(false);

    return (send, url, options) => {
        if (pending.current) return;
        pending.current = true;
        send(url, {
            ...options,
            onFinish: () => { pending.current = false; },
        });
    };
}
