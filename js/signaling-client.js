// js/signaling-client.js
export function setupSignaling(roomId, localVideo, remoteVideo, userType) {
  const peer = new Peer();

  peer.on('open', (id) => {
    const socket = new WebSocket(`ws://localhost:8080`);

    socket.onopen = () => {
      socket.send(JSON.stringify({ type: 'join', room: roomId }));
    };

    socket.onmessage = (message) => {
      const data = JSON.parse(message.data);
      if (data.type === 'signal') {
        peer.signal(data.data);
      }
    };

    peer.on('signal', (data) => {
      socket.send(JSON.stringify({ type: 'signal', data }));
    });

    // Media setup
    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
      .then((stream) => {
        localVideo.srcObject = stream;

        const call = peer.call(roomId, stream);
        call.on('stream', (remoteStream) => {
          remoteVideo.srcObject = remoteStream;
        });
      });
  });
}
