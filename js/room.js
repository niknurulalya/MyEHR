document.addEventListener('DOMContentLoaded', () => {
  const localVideo = document.getElementById('local-video');
  const remoteVideo = document.getElementById('remote-video');
  const myPeerIdSpan = document.getElementById('my-peer-id');
  const callBtn = document.getElementById('call-btn');
  const peerIdToCallInput = document.getElementById('peer-id-to-call');
  const toggleMicBtn = document.getElementById('toggle-mic');
  const toggleCameraBtn = document.getElementById('toggle-camera');
  const endCallBtn = document.getElementById('end-call');

  const peer = new Peer();
  let localStream = null;
  let currentCall = null;
  let micEnabled = true;
  let cameraEnabled = true;

  peer.on('open', id => {
    console.log('My peer ID:', id);
    if (myPeerIdSpan) myPeerIdSpan.textContent = id;
  });

  // Get media stream
  navigator.mediaDevices.getUserMedia({ video: true, audio: true })
    .then(stream => {
      localStream = stream;
      if (localVideo) localVideo.srcObject = stream;
    })
    .catch(err => {
      alert('Error accessing media devices.');
      console.error(err);
    });

  // Handle outgoing call
  if (callBtn) {
    callBtn.onclick = () => {
      const peerIdToCall = peerIdToCallInput.value.trim();
      if (!peerIdToCall) {
        alert('Please enter a peer ID to call');
        return;
      }
      if (!localStream) {
        alert('Local stream not ready.');
        return;
      }

      const call = peer.call(peerIdToCall, localStream);
      currentCall = call;

      call.on('stream', remoteStream => {
        if (remoteVideo) remoteVideo.srcObject = remoteStream;
      });

      call.on('error', err => {
        console.error('Call error:', err);
        alert('Call failed: ' + err);
      });
    };
  }

  // Handle incoming call
  peer.on('call', call => {
    if (!localStream) {
      alert('No local stream to answer call.');
      return;
    }

    currentCall = call;
    call.answer(localStream);

    call.on('stream', remoteStream => {
      if (remoteVideo) remoteVideo.srcObject = remoteStream;
    });

    call.on('error', err => {
      console.error('Call error:', err);
      alert('Incoming call error: ' + err);
    });
  });

  // Toggle Microphone
  if (toggleMicBtn) {
    toggleMicBtn.onclick = () => {
      micEnabled = !micEnabled;
      if (localStream) {
        localStream.getAudioTracks()[0].enabled = micEnabled;
      }
      toggleMicBtn.innerHTML = micEnabled
        ? '<i class="fas fa-microphone"></i>'
        : '<i class="fas fa-microphone-slash"></i>';
    };
  }

  // Toggle Camera
  if (toggleCameraBtn) {
    toggleCameraBtn.onclick = () => {
      cameraEnabled = !cameraEnabled;
      if (localStream) {
        localStream.getVideoTracks()[0].enabled = cameraEnabled;
      }
      toggleCameraBtn.innerHTML = cameraEnabled
        ? '<i class="fas fa-video"></i>'
        : '<i class="fas fa-video-slash"></i>';
    };
  }

  // End Call
  if (endCallBtn) {
    endCallBtn.onclick = () => {
      if (currentCall) {
        currentCall.close();
        currentCall = null;
        if (remoteVideo) remoteVideo.srcObject = null;
        alert('Call ended.');
      }
    };
  }
});
