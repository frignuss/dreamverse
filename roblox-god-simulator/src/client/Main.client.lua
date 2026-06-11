local CameraController = require(script.Parent:WaitForChild("CameraController"))
local HudController = require(script.Parent:WaitForChild("HudController"))
local TargetController = require(script.Parent:WaitForChild("TargetController"))

CameraController.start()
HudController.start()
TargetController.start()

print("[Godlands] Client ready")
