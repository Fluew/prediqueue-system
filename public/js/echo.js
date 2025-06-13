// Simple polling-based real-time updates for PrediQueue
class PrediQueueEcho {
    constructor() {
        this.channels = {};
        this.pollInterval = 5000; // 5 seconds
    }

    channel(channelName) {
        if (!this.channels[channelName]) {
            this.channels[channelName] = new Channel(channelName);
        }
        return this.channels[channelName];
    }

    startPolling() {
        setInterval(() => {
            // Fetch queue data from API
            fetch('/api/queue-data')
                .then(response => response.json())
                .then(data => {
                    // Trigger events for all listening channels
                    if (this.channels['queue-updates']) {
                        this.channels['queue-updates'].triggerEvent('queue.updated', data);
                    }
                })
                .catch(error => console.error('Polling error:', error));
        }, this.pollInterval);
    }
}

class Channel {
    constructor(name) {
        this.name = name;
        this.listeners = {};
    }

    listen(eventName, callback) {
        if (!this.listeners[eventName]) {
            this.listeners[eventName] = [];
        }
        this.listeners[eventName].push(callback);
        return this;
    }

    triggerEvent(eventName, data) {
        if (this.listeners[eventName]) {
            this.listeners[eventName].forEach(callback => {
                callback(data);
            });
        }
    }
}

// Initialize Echo and start polling
window.Echo = new PrediQueueEcho();
window.Echo.startPolling();

// Voice notification function
function playVoiceNotification(ticketNumber, serviceName) {
    if ('speechSynthesis' in window) {
        const utterance = new SpeechSynthesisUtterance(
            `Now serving ticket number ${ticketNumber} at ${serviceName}. Please proceed to the counter.`
        );
        utterance.rate = 0.8;
        utterance.volume = 0.8;
        utterance.pitch = 1.0;
        speechSynthesis.speak(utterance);
    }
}

// Sound notification function
function playNotificationSound() {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 1);
    } catch (error) {
        console.log('Audio notification not supported');
    }
}

// Export for global use
window.playVoiceNotification = playVoiceNotification;
window.playNotificationSound = playNotificationSound; 