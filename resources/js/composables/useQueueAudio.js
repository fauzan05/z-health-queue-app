import { ref } from 'vue';

export function useQueueAudio() {
    const audioUnlocked = ref(false);
    const isPlaying = ref(false);
    const audioQueue = [];
    let isProcessingQueue = false;

    /**
     * Unlock audio context - harus dipanggil setelah user interaction
     */
    const unlockAudio = async () => {
        try {
            // Play silent audio to unlock browser audio policy
            const silent = new Audio('data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA');
            silent.volume = 0.01;
            await silent.play();
            
            audioUnlocked.value = true;
            localStorage.setItem('queue-audio-unlocked', 'true');
            
            console.log('✅ Audio unlocked successfully');
            return true;
        } catch (err) {
            console.error('❌ Audio unlock failed:', err);
            return false;
        }
    };

    /**
     * Process audio queue - play audio announcements one by one
     */
    const processAudioQueue = async () => {
        if (isProcessingQueue || audioQueue.length === 0) {
            return;
        }

        isProcessingQueue = true;

        while (audioQueue.length > 0) {
            const audioData = audioQueue.shift();
            await playAudioNow(audioData.letterCode, audioData.number, audioData.counterName);
            
            // Small delay between announcements (500ms)
            if (audioQueue.length > 0) {
                await new Promise(resolve => setTimeout(resolve, 500));
            }
        }

        isProcessingQueue = false;
    };

    /**
     * Actually play the audio (internal function)
     */
    const playAudioNow = async (letterCode, number, counterName) => {

        try {
            isPlaying.value = true;

            // 1. Try to play opening audio (optional)
            try {
                const opening = new Audio('/audio/queue-opening.mp3');
                opening.volume = 1;
                
                await opening.play();
                
                // Wait for opening to finish
                await new Promise((resolve) => {
                    opening.onended = resolve;
                    opening.onerror = resolve; // Continue even if opening fails
                });
                
                // Small pause between opening and TTS
                await new Promise(resolve => setTimeout(resolve, 300));
            } catch (err) {
                console.warn('⚠️ Opening audio not found or failed, continuing with TTS only');
            }

            // 2. Text-to-Speech for queue number
            const text = `Nomor antrian ${letterCode} ${number}, silakan menuju ${counterName}`;
            
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 0.6; // Slightly slower for clarity
            utterance.pitch = 1;
            utterance.volume = 1;

            // Try to use Indonesian voice if available
            const voices = window.speechSynthesis.getVoices();
            const indonesianVoice = voices.find(voice => 
                voice.lang.includes('id-ID') || voice.lang.includes('id')
            );
            
            if (indonesianVoice) {
                utterance.voice = indonesianVoice;
                console.log('🗣️ Using voice:', indonesianVoice.name);
            }

            // Play TTS
            window.speechSynthesis.speak(utterance);

            // Wait for TTS to finish
            await new Promise((resolve) => {
                utterance.onend = resolve;
                utterance.onerror = resolve;
            });

            console.log('✅ Queue call audio completed:', text);
        } catch (err) {
            console.error('❌ Error playing queue audio:', err);
        } finally {
            isPlaying.value = false;
        }
    };

    /**
     * Play queue call audio (add to queue for sequential playback)
     * @param {string} letterCode - Service letter code (e.g., 'A', 'B')
     * @param {string|number} number - Queue number (e.g., '001', 1)
     * @param {string} counterName - Counter name (e.g., 'Loket 1')
     */
    const playQueueCall = async (letterCode, number, counterName) => {
        if (!audioUnlocked.value) {
            console.warn('⚠️ Audio not unlocked yet. Call unlockAudio() first.');
            return;
        }

        // Add to queue
        audioQueue.push({ letterCode, number, counterName });
        console.log(`📢 Audio queued: ${letterCode}${number} - ${counterName} (Queue length: ${audioQueue.length})`);

        // Process queue
        processAudioQueue();
    };

    /**
     * Check if audio was previously unlocked (from localStorage)
     */
    const checkPreviousUnlock = () => {
        const wasUnlocked = localStorage.getItem('queue-audio-unlocked') === 'true';
        if (wasUnlocked) {
            audioUnlocked.value = true;
        }
        return wasUnlocked;
    };

    /**
     * Load available voices (call after page load)
     */
    const loadVoices = () => {
        return new Promise((resolve) => {
            const voices = window.speechSynthesis.getVoices();
            if (voices.length > 0) {
                resolve(voices);
            } else {
                window.speechSynthesis.onvoiceschanged = () => {
                    resolve(window.speechSynthesis.getVoices());
                };
            }
        });
    };

    return {
        audioUnlocked,
        isPlaying,
        unlockAudio,
        playQueueCall,
        checkPreviousUnlock,
        loadVoices,
    };
}
