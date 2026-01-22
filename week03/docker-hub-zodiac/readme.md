In the following instructions, assume that username on Docker Hub is snoopy and that there is a repository in Docker Hub named toon.<br>
Download & extract docker-hub-zodiac.zip into your working directory.<br>

**Build Image from Dockerfile**
NOTE: Replace snoopy with your Docker Hub username.

```bash
docker build -t snoopy/zodiac:1.0.01 .
```

**Run image locally by starting a conatiner.**
NOTE: Replace snoopy with your Docker Hub username.

```bash
docker run -d -p 7777:80 --name zodiac snoopy/zodiac:1.0.01
```

**Test container locally in a browser**

```
http://localhost:7777
```

**Stop and remove container**

```bash
docker rm -f zodiac
```

Note: also delete the image

**Deploy container to docker hub**

```bash
docker login --username=snoopy
docker push snoopy/zodiac:1.0.01
```

**Pull container from docker hub and run locally**

```bash
docker pull snoopy/zodiac:1.0.01
docker run -d -p 7777:80 snoopy/zodiac:1.0.01
```

**Test container locally in a browser**

```
http://localhost:7777
```