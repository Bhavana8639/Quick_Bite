// poll(url, interval, callback)
// example: poll('/chef/orders_poll.php', 5000, data => { /* update DOM */ });
function poll(url, interval, cb){
  let stop = false;
  async function run(){
    while(!stop){
      try{
        const res = await fetch(url);
        if(res.ok){
          const data = await res.json();
          cb(data);
        }
      }catch(e){
        // ignore errors
      }
      await new Promise(r => setTimeout(r, interval));
    }
  }
  run();
  return ()=> stop = true; // returns stop function
}
